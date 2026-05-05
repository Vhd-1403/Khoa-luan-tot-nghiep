@php
    $fv = $product->variants->first();
@endphp
<div class="row g-4">
    <div class="col-md-5">
        <div class="p-4 bg-light rounded-3 text-center h-100 d-flex align-items-center justify-content-center">
            <img src="{{ Str::startsWith($product->thumbnail, 'http') ? $product->thumbnail : asset('storage/' . $product->thumbnail) }}" class="img-fluid rounded" alt="{{ $product->name }}">
        </div>
    </div>
    <div class="col-md-7">
        <div class="p-2">
            <div class="d-flex align-items-center mb-2">
                <span class="bg-primary text-white px-2 py-px rounded-1 fw-800 small text-uppercase me-2">Official</span>
                <span class="text-muted small">Thương hiệu: {{ $product->brand->name ?? $siteSettings['company_name'] }}</span>
            </div>
            <h4 class="fw-800 text-dark mb-3">{{ $product->name }}</h4>
            
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="fs-2 fw-800 text-danger">{{ number_format($fv->sale_price ?: $fv->price, 0, ',', '.') }}₫</div>
                @if($fv->sale_price)
                    <div class="text-muted text-decoration-line-through fs-5">{{ number_format($fv->price, 0, ',', '.') }}₫</div>
                    <div class="badge bg-danger rounded-pill">-{{ ($fv->price > 0) ? round((($fv->price - $fv->sale_price) / $fv->price) * 100) : 0 }}%</div>
                @endif
            </div>

            <p class="text-muted small mb-3" style="line-height: 1.6;">{{ Str::limit($product->summary, 200) }}</p>

            @if($product->technicalSpecifications->count() > 0)
                <div class="row g-2 mb-4">
                    @foreach($product->technicalSpecifications->take(6) as $spec)
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2 p-2 rounded bg-light border border-light" style="font-size: 12px;">
                                <i class="fas fa-check-circle text-primary opacity-50"></i>
                                <span class="fw-700 text-dark">{{ $spec->attribute->name }}:</span>
                                <span class="text-muted">{{ $spec->value }}</span>
                            </div>
                        </div>
                        @endforeach
                </div>
            @endif

            <div class="d-flex flex-wrap gap-2 mb-4">
                @foreach($product->variants as $v)
                    <span class="border rounded px-3 py-1 small fw-600 bg-white" style="cursor: pointer;">
                        @php $vals = $v->attributeValues->pluck('value')->toArray(); @endphp
                        {{ implode(' / ', $vals) ?: 'Mặc định' }}
                    </span>
                @endforeach
            </div>

            <div class="d-flex gap-3 mt-auto">
                <a href="{{ route('product.details', $product->slug) }}" class="btn btn-outline-primary flex-grow-1 fw-800 rounded-3 py-2">CHI TIẾT</a>
                <button class="btn btn-primary flex-grow-1 fw-800 rounded-3 py-2" onclick="addToCart({{ $fv->id }}, 1)">THÊM VÀO GIỎ</button>
            </div>
        </div>
    </div>
</div>
