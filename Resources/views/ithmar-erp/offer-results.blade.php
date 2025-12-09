@if(isset($offer->errorMessage))
    <div class="alert alert-warning kt-font-bold" role="alert">{{$offer->errorMessage}}</div>
@endif

@if(isset($offer->payLoad->offer))
    <div class="kt-portlet__body kt-margin-t-0 kt-padding-t-0">
        @foreach($offer->payLoad->offer as $offer)
        <div id="ithmaarOffer_{{$offer->fomKey}}">
            <div class="margin-bottom-1rem kt-margin-t-20">
                <h3 class="kt-section__title1">{{$offer->fpLocalName}}</h3>
            </div>
            <table class="table table-striped table-bordered table-hover datatable" id="offers_results_{{$offer->fomKey}}">
                <thead>
                <tr>
                    <th scope="col" style="width:30%">{{__('integrations::ithmaar.item')}}</th>
                    <th scope="col">{{__('integrations::ithmaar.value')}}</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($offer->offerParams as $offerParam)
                    <tr>
                        <td>{{isset($offerParam->paramName) ? $offerParam->paramName : ''}}</td>
                        <td class="kt-font-bold">{{isset($offerParam->paramValue) ? $offerParam->paramValue : ''}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <hr>
            <form action="{{route('integrations.ithmaar.offers.store')}}" method="POST" id="ithmar_create_offer" class="kt-form kt-form--label-right" data-async data-callback-block="#ithmaarOffer_{{$offer->fomKey}}" data-callback="createIthmaarRequestCallback" data-parsley-validate>
                @csrf
                <input type="hidden" name="fomKey" id="fomKey" value="{{$offer->fomKey}}" />
                <input type="hidden" name="fpCode" id="fnoKey" value="{{$offer->fpCode}}" />
                <input type="hidden" name="lead_id" id="lead_id" value="{{$lead->id}}" />
                @if(isset(collect($offer->offerParams)->where('paramName', 'Financed Amount')->first()->paramValue))
                <input type="hidden" name="amount" id="amount" value="{{collect($offer->offerParams)->where('paramName', 'Financed Amount')->first()->paramValue}}" />
                @else
                <input type="hidden" name="amount" id="amount" value="10" />
                @endif
                <div class="row">
                    <div class="col-lg-12 kt-align-right">
                        <button type="button" data-toggleit="#createCustomerInsideIthmaar_{{$lead->id}}" class="btn btn-pill btn-light">{{trans('integrations::ithmaar.cancel')}}</button>
                        <button type="submit" class="btn btn-pill btn-success"><i class="fa fa-check"></i> {{trans('integrations::ithmaar.create_request')}}</button>
                    </div>
                </div>
            </form>
        </div>
        @endforeach
    </div>
@endif
<script>
    /* Prepend Opportunity Response Timeline */
    function createIthmaarRequestCallback(data) {
        $("#ithmaarOffer_{{$offer->fomKey}}").unblock();
        $('#createCustomerInsideIthmaar_{{$lead->id}}').toggle().empty();
        $( "#lccaTimeline_{{$lead->id}} .infinite-scroll .jscroll-inner" ).prepend(data);
        hideNoActivitiesYet();
        globalFires();
    }
</script>