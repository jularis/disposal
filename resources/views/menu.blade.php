@if(!isset($innerLoop))
<ul class="nav clearfix">
@else
<ul class="">
@endif

@php

    if (Voyager::translatable($items)) {
        $items = $items->load('translations');
    }

@endphp

@foreach ($items as $item)

    @php

        $originalItem = $item;
        if (Voyager::translatable($item)) {
            $item = $item->translate($options->locale);
        }

        $listItemClass = null;
        $linkAttributes =  null;
        $styles = null;
        $icon = null;
        $submenu = null;
        $submenuToogle=null;
        $submenuchildren=null;
        $caret = null;
        $listItemClass=null;

        // Background Color or Color
        if (isset($options->color) && $options->color == true) {
            $styles = $item->color;
        }
        if (isset($options->background) && $options->background == true) {
            $styles = 'background-color:'.$item->color;
        }

        // With Children Attributes
        if(!$originalItem->children->isEmpty()) {
            $linkAttributes =  'class="dropdown-toggle" data-toggle="dropdown"';
            $caret = '<i class="fa fa-angle-down"></i>';
            $submenu='menu-item-has-children';
            $submenuchildren = 'dropnav-menu';
            $submenuToogle='';

            foreach($originalItem->children as $items2)
                {

                if(url($items2->link()) == url()->current()){

                $listItemClass = 'current';
                  }
                }
        }

        if(url($item->link()) == url()->current()){
                $listItemClass = 'current';
            }

        // Set Icon
        if(isset($options->icon) && $options->icon == true){
            $icon = '<i class="' . $item->icon_class . '"></i>';
        }

    @endphp

    <li class="{{ $listItemClass }} {{ $submenu }} {{ $item->icon_class }}" style="{{ $styles ?? '' }}">
        <a class=" {{ $submenuToogle }}" href="{{ url($item->link()) }}" target="{{ $item->target }}" style="{{ $styles ?? '' }}">
            {!! $icon !!}
           {{ $item->title }} {!! $caret !!}
        </a>

        @if(!$originalItem->children->isEmpty())
        <div class="dropnav-container">
        <ul class="{{ $submenuchildren }}">
                @foreach($originalItem->children as $items)
                @php

                if (Voyager::translatable($items)) {
                    $items = $items->translate($options->locale);
                }

                @endphp
                    <li><a class="" href="{{ url($items->link()) }}">{{$items->title}} </a> </li>
                @endforeach
        </ul>
        </div>
        @endif
    </li>
@endforeach
{{-- <li class="cat-black"><a href="#" class="icon-search md-trigger" data-modal="search-popup"></a></li> --}}
</ul>
