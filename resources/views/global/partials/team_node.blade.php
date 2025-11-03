<li>
    <a href="#">
        <div class="member-view-box">
            <div class="member-image 
                @if($node->owner_user_id == session('user.id')) blink-border @endif">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="">
                <div class="member-details">
                    <!--<strong>{{ $node->owner->name ?? 'Unknown' }}</strong><br>-->
                    <small>ID: {{ $node->external_id }}</small><br>
                    <span class="{{ $node->status == 'active' ? 'text-success' : 'text-danger' }}">
                        {{ ucfirst($node->status) }}
                    </span>
                </div>
            </div>
        </div>
    </a>

    @if($node->children->count() > 0)
        <ul>
            @foreach($node->children as $child)
                @include('global.partials.team_node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
