@extends('layouts.app')

@section('content')

<!-- Tree Styling -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<style>
.tree, .tree ul {
    list-style-type: none;
    position: relative;
}
.tree ul {
    margin-left: 20px;
    padding-left: 20px;
    border-left: 1px dashed #ccc;
}
.tree li {
    margin: 10px 0;
    padding-left: 10px;
    position: relative;
    transition: all 0.3s;
}
.tree li::before {
    content: "";
    position: absolute;
    top: 10px;
    left: -12px;
    width: 10px;
    height: 1px;
    border-top: 1px dashed #ccc;
}
.tree li .node {
    display: inline-block;
    padding: 12px 16px;
    border-radius: 10px;
    background: #ffffff;
    color: #333;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    font-size: 14px;
    min-width: 300px;
}
.tree li .node:hover {
    background: #2a3f56;
    color: #fff;
    cursor: pointer;
    transition: all 0.3s;
}
.badge {
    font-size: 12px;
    margin-right: 5px;
}
</style>

<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-user-plus"></i> Tree View</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Tree View</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                <h4 class="mb-4">User Tree View</h4>
                <ul class="tree">
                    @foreach ($tree as $node)
                        @include('tree.user-node', ['node' => $node])
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.tree li > .node').forEach(function (node) {
        node.style.cursor = 'pointer';
        node.addEventListener('click', function (e) {
            e.stopPropagation(); // don't affect parent nodes
            const ul = node.parentElement.querySelector(':scope > ul');
            if (ul) {
                ul.style.display = (ul.style.display === 'none') ? 'block' : 'none';
            }
        });
    });
});
</script>
@endpush
