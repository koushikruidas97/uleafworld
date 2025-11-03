<div class="col-md-3">
    <div class="card shadow-sm border-0 text-center">
        <div class="card-body">
            <div class="text-primary mb-2">
                <i class="{{ $icon }} fa-2x"></i>
            </div>
            <h5 class="fw-bold">{{ $title }}</h5>
            <h4>{{ $value }}</h4>
            @if(!empty($subtitle))
                <small class="text-muted">{{ $subtitle }}</small>
            @endif
        </div>
    </div>
</div>
