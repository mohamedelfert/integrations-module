{{--
@push('header-menu-hidden-first')
    @haspermission('index-google-accounts')
        <li class="kt-menu__item  kt-menu__item--submenu" data-ktmenu-submenu-toggle="hover" aria-haspopup="true">
            <a href="javascript:;" class="kt-menu__link kt-menu__toggle">
                <i class="fab fa-google kt-menu__link-bullet"><span></span></i>
                <span class="kt-menu__link-text">{{trans('left_aside.google_accounts')}}</span>
                <i class="kt-menu__hor-arrow la la-angle-right"></i>
            </a>
            <div class="kt-menu__submenu kt-menu__submenu--classic kt-menu__submenu--right">
                <ul class="kt-menu__subnav">
                    <li class="kt-menu__item " aria-haspopup="true">
                        <a href="{{route('integrations.google.index')}}" data-8xload class="kt-menu__link ">
                            <span class="kt-menu__link-text">{{trans('left_aside.manage_google_accounts')}}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
    @endhaspermission
@endpush
--}}