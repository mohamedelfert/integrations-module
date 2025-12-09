@if(isset($boxed_view))
<div class="add-action-box" id="createCustomerInsideIthmaar_{{$lead->id}}">
    <div class="row">
        <div class="col-md-12">
        @endif
            <div id="ithmarCreateOffer_{{$lead_id}}">
                <form action="{{route('integrations.ithmaar.offers.create_offer_master')}}" method="POST" id="ithmar_create_offer" class="kt-form kt-form--label-right" data-async data-callback-block="#ithmarCreateOffer_{{$lead_id}}" data-callback="prependGeneratedOfferResults" data-parsley-validate>
                    @csrf
                    <input type="hidden" name="pmKey" id="pmKey" value="1286" />
                    <input type="hidden" name="bpKey" id="bpKey" value="{{$bpKey}}" />
                    <input type="hidden" name="lead_id" id="lead_id" value="{{$lead_id}}"/>
                    <div class="kt-portlet__body">
                        <div class="margin-bottom-1rem">
                            <h3 class="kt-section__title1">{{__('integrations::ithmaar.create_offer')}}</h3>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-4">
                                <label>{{__('integrations::ithmaar.calculation_mode')}}</label>
                                <select class="form-control kt-selectpicker" data-live-search="true" id="calculationMode" name="calculationMode" required data-parsley-trigger="change focusout" onchange="updateCalculationMode($(this).find(':selected').val())">
                                    <option value="" disabled>{{__('integrations::ithmaar.calculation_mode')}}</option>
                                    <option value="B" selected>Calculate Balloon Amount</option>
                                    <option value="C">Calculate Down Payment</option>
                                    <option value="G">Generate Installments</option>
                                    <option value="P">Calculate Principal</option>
                                </select>
                            </div>
                            <div class="col-lg-2">
                                <label>{{trans('integrations::ithmaar.principal')}}</label>
                                <input name="principal" id="principal" class="form-control" type="number" required placeholder="{{trans('integrations::ithmaar.principal')}}" data-parsley-trigger="change focusout" />
                            </div>

                            <div class="col-lg-2" id="downPaymentTypeCon">
                                <label>{{__('integrations::ithmaar.downpayment_type')}}</label>
                                <select class="form-control kt-selectpicker" data-live-search="true" id="downPaymentType" name="downPaymentType" required data-parsley-trigger="change focusout">
                                    <option value="A" selected>Amount</option>
                                    <option value="P">Percent</option>
                                </select>
                            </div>
                            <div class="col-lg-2">
                                <label>{{trans('integrations::ithmaar.down_payment')}}</label>
                                <input name="downPayment" id="downPayment" class="form-control" type="number" required placeholder="{{trans('integrations::ithmaar.down_payment')}}" data-parsley-trigger="change focusout" />
                            </div>
                            <div class="col-lg-2">
                                <label>{{trans('integrations::ithmaar.tenure')}}</label>
                                <input name="tenure" id="tenure" class="form-control" type="number" required placeholder="{{trans('integrations::ithmaar.tenure')}}" data-parsley-trigger="change focusout" />
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-2">
                                <label>{{trans('integrations::ithmaar.installment_amount')}}</label>
                                <input name="installmentAmount" id="installmentAmount" class="form-control" type="number" required placeholder="{{trans('integrations::ithmaar.installment_amount')}}" data-parsley-trigger="change focusout" />
                            </div>
                            <div class="col-lg-2">
                                <label>{{trans('integrations::ithmaar.monthly_income')}}</label>
                                <input name="monthlyIncome" id="monthlyIncome" class="form-control" type="number" required placeholder="{{trans('integrations::ithmaar.monthly_income')}}" data-parsley-trigger="change focusout" />
                            </div>
                            <div class="col-lg-2">
                                <label>{{trans('integrations::ithmaar.monthly_debits')}}</label>
                                <input name="monthlyDebits" id="monthlyDebits" class="form-control" type="number" required placeholder="{{trans('integrations::ithmaar.monthly_debits')}}" data-parsley-trigger="change focusout" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12 kt-align-right">
                                <button type="button" data-toggleit="#createCustomerInsideIthmaar_{{$lead_id}}" class="btn btn-pill btn-light">{{trans('integrations::ithmaar.cancel')}}</button>
                                <button type="submit" class="btn btn-pill btn-primary"><i class="fa fa-magnifying-glass"></i> {{trans('integrations::ithmaar.apply')}}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            @if(isset($boxed_view))
        </div>
    </div>
</div>
@endif

<!-- Load Activity Type Outcomes -->
<script>
    function prependGeneratedOfferResults(data) {
        $(document).find("#ithmarCreateOffer_{{$lead_id}}").html('<div class="kt-spinner kt-spinner--brand kt-margin-t-20 kt-margin-b-10 margin-auto"></div>');
        $(document).find("#ithmarCreateOffer_{{$lead_id}}").html(data);
        $("#ithmarCreateOffer_{{$lead_id}}").unblock();
        globalFires();
    }

    function updateCalculationMode(calculationMode) {
        switch (calculationMode) {
            case 'B':
                requireThisField('#principal', true)
                requireThisField('#downPaymentType', true, '#downPaymentTypeCon')
                requireThisField('#downPayment', true)
                requireThisField('#installmentAmount', true)
                break;
            case 'C':
                requireThisField('#principal', true)
                requireThisField('#downPaymentType', false, '#downPaymentTypeCon')
                requireThisField('#downPayment', false)
                requireThisField('#installmentAmount', true)
                break;
            case 'G':
                requireThisField('#principal', true)
                requireThisField('#downPaymentType', true, '#downPaymentTypeCon')
                requireThisField('#downPayment', true)
                requireThisField('#installmentAmount', false)
                break;
            case 'P':
                requireThisField('#principal', false)
                requireThisField('#downPaymentType', true, '#downPaymentTypeCon')
                requireThisField('#downPayment', true)
                requireThisField('#installmentAmount', true)
                break;
            default:
                break;
        }
    }

    function requireThisField(fieldId, is_required, hideShowName = null) {
        if(is_required){
            $(fieldId).attr('required', true);
            if(hideShowName){
                $(hideShowName).fadeIn('fast');
            }else{
                $(fieldId).closest('div').fadeIn('fast');
            }
        }else{
            $(fieldId).attr('required', false);
            $(fieldId).removeAttr('required');
            if(hideShowName){
                $(hideShowName).fadeOut('fast');
            }else{
                $(fieldId).closest('div').fadeOut('fast');
            }
        }
    }
</script>