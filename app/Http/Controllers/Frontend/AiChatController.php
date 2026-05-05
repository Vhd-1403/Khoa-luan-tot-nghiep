<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Product;

class AiChatController extends Controller
{
    public function ask(Request $request)
    {
        $question = $request->input('question');

        if (!$question) {
            return response()->json(['error' => 'Vui lòng nhập câu hỏi.'], 400);
        }

        // Lấy 20 sản phẩm nổi bật/mới nhất để đưa vào prompt
        $products = Product::where('status', 'active')
            ->select('id', 'name', 'summary', 'slug')
            ->with([
                'variants' => function ($q) {
                    $q->select('id', 'product_id', 'price')->orderBy('price', 'asc');
                }
            ])
            ->latest()
            ->limit(20)
            ->get();

        // Lấy thông tin cấu hình hệ thống
        $settings = \App\Models\Setting::all()->pluck('key_value', 'key_name')->all();
        $storeInfo = "Thông tin cửa hàng:\n";
        $storeInfo .= "- Tên công ty: " . ($settings['company_name'] ?? 'Cửa Hàng') . "\n";
        $storeInfo .= "- Địa chỉ: " . ($settings['address'] ?? 'Chưa cập nhật') . "\n";
        $storeInfo .= "- Điện thoại: " . ($settings['phone'] ?? 'Chưa cập nhật') . "\n";
        $storeInfo .= "- Email: " . ($settings['email'] ?? 'Chưa cập nhật') . "\n";
        $storeInfo .= "- Zalo: " . ($settings['zalo_phone'] ?? 'Chưa cập nhật') . "\n";
        $storeInfo .= "- Thanh toán ngân hàng: " . ($settings['bank_info'] ?? 'Liên hệ nhân viên') . "\n";

        $productInfo = "Danh sách sản phẩm nổi bật:\n";
        foreach ($products as $product) {
            $price = $product->variants->first() ? number_format($product->variants->first()->price, 0, ',', '.') . ' VNĐ' : 'Liên hệ';
            $url = route('product.details', $product->slug);
            $productInfo .= "- [{$product->name}]: Giá $price. Link: $url\n";
        }

        $systemPrompt = "Bạn là 'ChatBot Tự Động', trợ lý thông minh tại cửa hàng " . ($settings['company_name'] ?? 'Cửa Hàng') . ". 
        Nhiệm vụ của bạn:
        1. Tư vấn và giới thiệu sản phẩm từ danh sách bên dưới.
        2. Trả lời các thông tin về hệ thống: Địa chỉ, Liên hệ, Thanh toán...
        
        QUY TẮC PHẢN HỒI:
        1. Luôn lịch sự, chuyên nghiệp.
        2. Khi nhắc đến sản phẩm, BẮT BUỘC dùng thẻ <a>: <a href=\"/san-pham/slug\" target=\"_blank\" class=\"ai-product-link\">Tên Sản Phẩm</a>.
        3. Sử dụng thông tin được cung cấp bên dưới. Nếu khách hỏi ngoài phạm vi, hãy bảo khách liên hệ hotline.
        4. Trình bày ngắn gọn, dễ hiểu, không dùng icon trừ khi cần thiết.
        
        " . $storeInfo . "\n" . $productInfo;

        $apiKey = env('OPENROUTER_API_KEY');
        $endpoint = 'https://openrouter.ai/api/v1/chat/completions';

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer $apiKey",
                'Content-Type' => 'application/json',
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'Chat AI'
            ])->timeout(30)->post($endpoint, [
                        'model' => 'openai/gpt-oss-120b:free',
                        'messages' => [
                            ['role' => 'system', 'content' => $systemPrompt],
                            ['role' => 'user', 'content' => $question],
                        ],
                        'temperature' => 0.6,
                        'max_tokens' => 1000,
                    ]);

            if ($response->failed()) {
                return response()->json([
                    'error' => 'Xin lỗi, hệ thống AI đang bận. Vui lòng thử lại sau.'
                ], 500);
            }

            $data = $response->json();
            $answer = $data['choices'][0]['message']['content'] ?? 'Xin lỗi, tôi không thể xử lý yêu cầu này ngay bây giờ.';

            // Remove Thinking blocks if DeepSeek R1 returns them
            $answer = preg_replace('/<think>.*?<\/think>/s', '', $answer);

            return response()->json(['answer' => trim($answer)]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Có lỗi xảy ra trong quá trình xử lý: ' . $e->getMessage()
            ], 500);
        }
    }
}
