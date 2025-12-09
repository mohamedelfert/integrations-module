@section('title', trans('dashboard.dashboard'))

<!-- begin:: Aside -->
<button class="kt-aside-close " id="kt_aside_close_btn"><i class="la la-close"></i></button>
<div class="kt-aside  kt-aside--fixed  kt-grid__item kt-grid kt-grid--desktop kt-grid--hor-desktop" id="kt_aside">

    <!-- begin:: Aside Menu -->
    <div class="kt-aside-menu-wrapper bg-white kt-grid__item kt-grid__item--fluid" id="kt_aside_menu_wrapper">
        <div id="kt_aside_menu" class="kt-aside-menu " data-ktmenu-vertical="1" data-ktmenu-scroll="1">
            <div class="filter-box">
                <!--begin: Search Form -->
                <form id="search_google_form">
                    @csrf
                    <div class="col-md-12">
                        <div class="accordion accordion-light  accordion-toggle-arrow" id="filter_accordion">
                            <div class="card">
                                <div class="card-header" id="main_filter_heading">
                                    <div class="card-title" data-toggle="collapse" data-target="#main_filter_collapse" aria-expanded="true" aria-controls="main_filter_collapse">
                                        <i class="fa fa-filter"></i> {{__('integrations::google.filter')}}
                                    </div>
                                </div>
                                <div id="main_filter_collapse" class="collapse show" aria-labelledby="main_filter_heading" data-parent="#filter_accordion">
                                    <div class="card-body">

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="kt-form__actions">
                            <button type="reset" class="btn btn-secondary btn-block" id="m_reset">{{trans('integrations::google.reset')}}</button>
                            <button type="reset" class="btn btn-primary btn-block" id="m_search">{{trans('integrations::google.apply')}}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- end:: Aside Menu -->
</div>
<!-- end:: Aside -->

<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <!-- begin:: Content -->
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <!-- begin:: Content -->
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <div class="card">
                @haspermission('add-google-account')
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>{{trans('integrations::google.google_accounts')}}</span>
                        <a class="btn btn-focus m-btn m-btn--custom m-btn--pill m-btn--icon m-btn--air" href="{{ route('integrations.google.store') }}">
                            <span>
                                <i class="la la-plus"></i>
                                <span>{{trans('integrations::google.add_account')}}</span>
                            </span>
                        </a>
                    </div>
                @endhaspermission

                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse ($accounts as $account)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $account->name }}</span>
                                @haspermission('delete-google-account')
                                    <form action="{{ route('integrations.google.destroy', $account) }}" method="post">
                                        {{ csrf_field() }}
                                        {{ method_field('delete') }}

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="la la-trash"></i> {{__('integrations::google.delete_account')}}
                                        </button>
                                    </form>
                                @endhaspermission
                            </li>
                        @empty
                            <li class="list-group-item">
                                {{trans('integrations::google.no_google_accounts')}}
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <!-- end:: Content -->
    </div>
    <!-- end:: Content -->
</div>