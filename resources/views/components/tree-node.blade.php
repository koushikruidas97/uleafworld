<li>
    <a href="javascript:void(0);">
        <div class="member-view-box">
            <div class="member-image">
                <img src="{{ asset('backend/images/profile.png') }}" alt="Member">
                <div class="member-details">
                    <h3>
                        {{ $user->name }} ({{ $user->user_id }})
                        @if(!empty($user->side))
                            <span 
                                @if(strtoupper($user->side) == 'L')
                                    style="color: green; font-weight: bold;"
                                @else
                                    style="color: red; font-weight: bold;"
                                @endif
                            >
                                [{{ strtoupper(substr($user->side, 0, 1)) }}]
                            </span>
                        @endif
                    </h3>
                </div>
            </div>
        </div>
    </a>

    @if($user->children && $user->children->count() > 0)
        <ul>
            @foreach($user->children as $child)
                @include('components.tree-node', ['user' => $child])
            @endforeach
        </ul>
    @endif
</li>
