<div class="add-action-box" id="createCustomerInsideIthmaar_{{$lead->id}}">
    <div class="row">
        <div class="col-md-12">
            <form action="{{route('integrations.ithmaar.store_customer')}}" method="POST" id="createCustomerInsideIthmaarForm_{{$lead->id}}" class="kt-form kt-form--label-right" data-async data-callback-block="#createCustomerInsideIthmaar_{{$lead->id}}" data-callback="createIthmaarCustomerRequestCallback" data-parsley-validate>
                @csrf
                <input type="hidden" name="CrmKey" id="CrmKey" value="{{$lead->id}}" />
                <input type="hidden" name="CustomerActive" id="CustomerActive" value="T" />
                
                <div class="kt-portlet__body">
                    <div class="margin-bottom-1rem">
                        <h3 class="kt-section__title1">{{__('integrations::ithmaar.erp_create_customer')}}</h3>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-2">
                            <label>{{__('integrations::ithmaar.type')}}</label>
                            <select class="form-control kt-selectpicker" data-live-search="true" id="BpType" name="BpType" required data-parsley-trigger="change focusout">
                                <option value="P">Individual</option>
                                <option value="C">Corporate</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label>{{trans('integrations::ithmaar.customer_name')}}</label>
                            <input name="LocalName" id="LocalName" class="form-control" type="text" value="{{$lead->full_name}}" required placeholder="{{trans('integrations::ithmaar.customer_name')}}" data-parsley-trigger="change focusout" />
                        </div>
                        <div class="col-lg-2">
                            <label>{{__('integrations::ithmaar.nationality')}}</label>
                            <select class="form-control kt-selectpicker" data-live-search="true" id="CouKey" name="CouKey" required data-parsley-trigger="change focusout">
                                @foreach($nationalities_list as $option)
                                <option value="{{$option['value']}}" @if($option['value'] == 1) selected @endif>{{$option['label']}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label>{{__('integrations::ithmaar.identifier_type')}}</label>
                            <select class="form-control kt-selectpicker" data-live-search="true" id="IdentityType" name="IdentityType" required data-parsley-trigger="change focusout">
                                <option value="1">CIVIL ID</option>
                                <option value="2">PASSPORT</option>
                                <option value="3">DRIVING LICENSE</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label>{{trans('integrations::ithmaar.identity_number')}}</label>
                            <input name="IdentityNumber" id="IdentityNumber" class="form-control" type="text" value="" required placeholder="{{trans('integrations::ithmaar.identity_number')}}" data-parsley-trigger="change focusout" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 kt-align-right">
                            <button type="button" data-toggleit="#createCustomerInsideIthmaar_{{$lead->id}}" class="btn btn-pill btn-light">{{trans('integrations::ithmaar.cancel')}}</button>
                            <button type="submit" class="btn btn-pill btn-primary">{{trans('integrations::ithmaar.next')}}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    function createIthmaarCustomerRequestCallback(data) {
        $("#createCustomerInsideIthmaar_{{$lead->id}}").unblock();
        $(document).find("#createCustomerInsideIthmaar_{{$lead->id}}").html('<div class="kt-spinner kt-spinner--brand kt-margin-t-20 kt-margin-b-10 margin-auto"></div>');
        $(document).find("#createCustomerInsideIthmaar_{{$lead->id}}").html(data);
        $("#createCustomerInsideIthmaar_{{$lead->id}}").unblock();
        globalFires();
    }
</script>