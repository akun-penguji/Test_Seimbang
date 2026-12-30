<div class="vertical-menu mt-4">

    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled">
                @foreach(getLabels() as $k => $l)
                    <li class="menu-title text-uppercase" style="font-weight: 800;">{{ $l->urai }}</li>
            
                    @foreach(getMenus() as $parent)
                        @if($l->id == $parent->label)
                            @if($parent->children->count())
                                @if($parent->islink=='1')
                                    @can($parent->name)
                                        <li class="{{ Route::is($parent->name) ? 'active' : ''  }}">
                                            <a href="{{ route($parent->name) }}" class='waves-effect'>
                                                <i class="mdi {{ $parent->icon ? $parent->icon : 'mdi-circle' }}"></i>
                                                <span>{{ $parent->display_name }}</span>
                                            </a>
                                        </li>
                                    @endcan
                                @else
                                    @can($parent->name)
                                        <li class="{{ Route::is($parent->name) ? 'active' : '' }}">
                                            <a href="#menu-{{ $parent->id }}" 
                                            data-bs-toggle="collapse" 
                                            aria-expanded="{{ Route::is($parent->name) || $parent->children->some(fn($child) => Route::is($child->name)) ? 'true' : 'false' }}" 
                                            class="has-arrow waves-effect">
                                                <i class="mdi {{ $parent->icon ? $parent->icon : 'mdi-circle' }}"></i>
                                                <span>{{ $parent->display_name }}</span>
                                            </a>
                                            
                                            <ul id="menu-{{ $parent->id }}" 
                                                class="sub-menu collapse {{ Route::is($parent->name) || $parent->children->some(fn($child) => Route::is($child->name)) ? 'show' : '' }}">
                                                @foreach ($parent->children as $child)
                                                    @can($child->name)
                                                        <li class="{{ Route::is($child->name) ? 'active' : '' }}">
                                                            <a href="{{ route($child->name) }}">
                                                                <i class="mdi {{ $child->icon ? $child->icon : 'mdi-circle' }}"></i> 
                                                                {{ $child->display_name }}
                                                            </a>
                                                        </li>
                                                    @endcan
                                                @endforeach
                                            </ul>
                                        </li>
                                    @endcan
                                @endif
                            @else
                                @can($parent->name)
                                    @if($parent->is_link == 1)
                                        <li class="{{ Route::is($parent->name) ? 'active' : ''  }}">
                                            <a href="{{ route($parent->name) }}" class='waves-effect'>
                                                <i class="mdi {{ $parent->icon ? $parent->icon : 'mdi-circle' }}"></i>
                                                <span>{{ $parent->display_name }}</span>
                                            </a>
                                        </li>
                                    @else
                                        <li class="{{ Route::is($parent->name) ? 'active' : ''  }}">
                                            <a href="javascript:void(0)" class='waves-effect'>
                                                <i class="mdi {{ $parent->icon ? $parent->icon : 'mdi-circle' }}"></i>
                                                <span>{{ $parent->display_name }}</span>
                                            </a>
                                        </li>
                                    @endif
                                @endcan
                            @endif
                        @endif  
                    @endforeach
                @endforeach
            </ul>
            
        </div>
    </div>
</div>