<li>
    <div class="node">
        <strong>
            <span class="badge {{ $node['is_active'] ? 'bg-success' : 'bg-danger' }}">
                {{ $node['is_active'] ? 'Active' : 'Blocked' }}
            </span>
            {{ $node['name'] }} ({{ $node['user_id'] }})
        </strong><br>
        <small class="text-muted d-block mt-1">
            <i class="fas fa-envelope"></i> {{ $node['email'] }}<br>
            <i class="fas fa-phone"></i> {{ $node['mobile'] }}<br>
            <i class="fas fa-wallet"></i> ₹{{ number_format($node['fund_wallet'], 2) }} /
            ₹{{ number_format($node['working_wallet'], 2) }}
        </small>
    </div>

    @if (!empty($node['children']))
        <ul>
            @foreach ($node['children'] as $child)
                @include('tree.user-node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
