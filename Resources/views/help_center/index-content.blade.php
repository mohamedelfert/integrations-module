@section('title', __('main.help_center'))

<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-margin-t-10">
    <!-- begin:: Content -->
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <!-- begin:: Content -->
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__body">
                    <div class="row">
                        <div class="col-md-10 offset-md-1">
                            <div class="row py-2">
                                <div class="col-4 kt-align-center">
                                    <img class="kt-margin-b-20 help-center-header-img" src="{{asset('8x/assets/img/help-center-bg.png')}}" alt="{{__('main.help_center')}}">
                                </div>
                                <div class="col-8">
                                    <h1 class="help-center-header-title">{{__('main.welcome_to')}} <span class="kt-font-brand kt-font-boldest" data-8xloadtitle>{{__('main.help_center')}}</span></h1>
                                    <h4 class="text-muted kt-margin-b-10 help-center-header-desc">{{__('main.crafted_content_to_help_you')}}</h4>
                                    <form action="{{route('integrations.help-centrer.search')}}" method="POST" id="search_help_center" class="kt-form kt-form--label-right" autocomplete="off" data-parsley-validate="">
                                        @csrf
                                        <div class="form-group row">
                                            <div class="col-md-8 col-sm-12">
                                                <div class="input-group input-group-lg">
                                                    <input name="kb_search_term" id="kb_search_term" class="form-control" placeholder="{{__('main.how_to')}}" data-parsley-trigger="change focusout" autocomplete="off">
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn btn-icon btn-lg btn-brand">
                                                            <i class="fa fa-search kt-font-light"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="shadow-80">

                    <div class="row py-4">
                        <div class="col-md-8 offset-md-2 col-sm-12">
                            <div class="kt-widget4" id="kbSearchResults"></div>
                            <div class="help-post-holder"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- end:: Content -->
    </div>
    <!-- end:: Content -->
</div>