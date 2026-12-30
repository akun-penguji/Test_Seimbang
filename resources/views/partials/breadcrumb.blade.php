<div class="row mx-1">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <?php $get_pagename = array_keys($breadcrumb); ?>
            <h4 class="mb-0 font-size-18">{{ end($get_pagename) }}</h4>

            @if (1 < count($breadcrumb))
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    @foreach ($breadcrumb as $name => $url)
                        @if (is_null($url))
                            <li class="breadcrumb-item active" aria-current="page" data-toggle="tooltip"
                                title="{{ $name }}" style="cursor: help;">
                                {{ Str::limit($name, 57) }}
                            </li>
                        @else
                            <li class="breadcrumb-item" data-toggle="tooltip" title="{{ $name }}">
                                <a href="{{ url($url) }}">{{ Str::limit($name, 57) }}</a>
                            </li>
                        @endif
                    @endforeach
                </ol>
            </div>
            @endif
        </div>
    </div>
</div>