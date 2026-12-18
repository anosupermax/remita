<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<title>Pay a biller</title>

<link rel="shortcut icon" href="{{ asset('assets/remita/img/favicon-remita.png') }}" type="image/x-icon">
<link rel="stylesheet" href="{{ asset('assets/remita/css/onepage-bundle.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/remita/css/avs-bundle.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/remita/css/font-awesome.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/remita/css/remita-fonts.css') }}">
<link rel="stylesheet" href="{{ asset('assets/remita/css/remita-site-chrome.css') }}">
<script src="https://js.paystack.co/v1/inline.js"></script>
<style>
    .wrapper { background-color: #ffffff !important; }
    .rm-biller-sub { margin: 2px 0 0; padding: 0; color: #9e9b9b; font-size: 12.5px; font-weight: 600; letter-spacing: .3px; line-height: 1.6; }
    textarea.form-control { resize: vertical; min-height: 66px; }
    .rm-pay-row { display: flex; flex-wrap: wrap; width: 100%; margin-left: 0; margin-right: 0; clear: both; }
    .rm-pay-row > .form-group { float: none; box-sizing: border-box; }
    @media (min-width: 992px) { .rm-pay-row > .form-group.col-md-6 { width: 50%; } }
    @media (max-width: 991px) { .rm-pay-row > .form-group { width: 100%; } }

    .rm-phone-wrap { position: relative; }
    .rm-phone-wrap .rm-phone-prefix {
        position: absolute; left: 2px; top: 2px; bottom: 2px; width: 70px; z-index: 2;
        display: flex; align-items: center; justify-content: center; gap: 5px;
        border-right: 1px solid #e3e3e3; background: #fff; pointer-events: none;
        font-size: 12.5px; font-weight: 600; color: #555;
    }
    .rm-phone-wrap input.form-control { padding-left: 84px; }
    .rm-phone-wrap .ng-flag {
        display: inline-block; width: 17px; height: 11px; flex-shrink: 0; border: 1px solid #e0e0e0;
        background: linear-gradient(to right, #008751 0 33.33%, #fff 33.33% 66.66%, #008751 66.66% 100%);
    }

    .rm-methods { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 2px; }
    .rm-method {
        flex: 1 1 220px; display: flex; align-items: center; gap: 12px; padding: 12px 14px;
        border: 2px solid #ebebeb; border-radius: 4px; background: #fff; color: #444;
        text-align: left; cursor: pointer; font-family: inherit; line-height: 1.5;
        transition: border-color .15s ease, background-color .15s ease;
    }
    .rm-method:hover { border-color: #f7b08f; }
    .rm-method.active { border-color: #f36b38; background: #fff8f4; }
    .rm-method > .fa:first-child { font-size: 22px; color: #f36b38; flex-shrink: 0; }
    .rm-method span { flex: 1; min-width: 0; }
    .rm-method b { display: block; font-size: 14px; color: #212121; font-weight: 700; }
    .rm-method small { display: block; font-size: 12px; color: #888; }
    .rm-method .rm-method-check { font-size: 16px; color: #f36b38; opacity: 0; flex-shrink: 0; }
    .rm-method.active .rm-method-check { opacity: 1; }

    #transferBox {
        display: none; clear: both; margin: 0 0 15px; background: #fff;
        border: 1px solid #e0e0e0; border-radius: 4px; overflow: hidden;
    }
    #transferBox.show { display: block; }
    .va-head {
        background: #f27906; color: #fff; padding: 12px 15px;
        display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    }
    .va-head h3 {
        margin: 0; padding: 0; color: #fff; font-size: 14px; font-weight: 700;
        letter-spacing: 1.5px; text-transform: uppercase; line-height: 1.5;
    }
    .va-head h3 i { margin-right: 6px; }
    .va-live {
        font-size: 10.5px; font-weight: 600; padding: 3px 10px; border-radius: 20px;
        border: 1px solid rgba(255,255,255,.8); letter-spacing: 1px; text-transform: uppercase; white-space: nowrap;
    }
    .va-timer { font-size: 11px; font-weight: 600; background: rgba(0,0,0,.12); padding: 4px 10px; border-radius: 20px; white-space: nowrap; }
    .va-body { padding: 18px; }
    .va-bank {
        display: flex; align-items: center; gap: 12px; background: #f2f2f2;
        border: 1px solid #e6e6e6; border-radius: 4px; padding: 10px 12px; margin-bottom: 12px;
    }
    .va-bank-logo {
        width: 38px; height: 38px; border-radius: 4px; background: #1f2937; color: #fff;
        display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 18px; flex-shrink: 0;
    }
    .va-bank small { display: block; color: #9e9b9b; font-size: 10.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; line-height: 1.3; }
    .va-bank b { font-size: 14px; color: #333; line-height: 1.5; }
    .va-acct {
        background: #f2f2f2; border: 1px solid #e6e6e6; border-radius: 4px;
        padding: 14px; text-align: center; margin-bottom: 12px;
    }
    .va-acct small { display: block; color: #9e9b9b; font-size: 11px; letter-spacing: 1.5px; text-transform: uppercase; font-weight: 600; }
    .va-acct .num {
        font-family: Consolas, "Courier New", monospace; font-size: 30px; font-weight: 700;
        letter-spacing: 3px; margin: 4px 0 8px; color: #212121; word-break: break-all; line-height: 1.2;
    }
    .copy-btn {
        background: #fff; border: 1px solid #f36b38; color: #f36b38; border-radius: 20px;
        padding: 5px 16px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: inherit;
    }
    .copy-btn:hover { background: #f36b38; color: #fff; }
    .va-rows { border: 1px solid #e6e6e6; border-radius: 4px; overflow: hidden; margin-bottom: 12px; }
    .va-row {
        display: flex; justify-content: space-between; align-items: center; gap: 10px;
        padding: 10px 12px; font-size: 13px; border-bottom: 1px solid #eee;
        flex-wrap: wrap; line-height: 1.7; color: #333;
    }
    .va-row:last-child { border-bottom: 0; }
    .va-row > span:first-child { color: #777; font-weight: 600; }
    .va-row b { font-weight: 700; text-align: right; word-break: break-word; max-width: 70%; }
    .copy-inline {
        border: 1px solid #ddd; background: #fff; border-radius: 3px; padding: 2px 8px;
        font-size: 11px; font-weight: 600; cursor: pointer; margin-left: 6px; color: #555; font-family: inherit;
    }
    .copy-inline:hover { border-color: #f36b38; color: #f36b38; }
    .va-note {
        font-size: 12.5px; color: #555; background: #fffaf3; border-left: 3px solid #f27906;
        padding: 10px 12px; line-height: 1.7; margin-bottom: 12px;
    }
    .va-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .btn-confirm {
        flex: 1 1 180px; border: 0; background: #f36b38; color: #fff; border-radius: 20px;
        padding: 12px 18px; font-size: 14px; font-weight: 700; letter-spacing: .5px;
        cursor: pointer; min-height: 42px; font-family: inherit;
    }
    .btn-confirm:hover { background: #d9541f; }
    .btn-refresh {
        flex: 0 0 auto; border: 1px solid #d0d0d0; background: #fff; color: #555; border-radius: 20px;
        padding: 12px 18px; font-size: 12px; font-weight: 600; cursor: pointer; min-height: 42px; font-family: inherit;
    }
    .btn-refresh:hover { border-color: #f36b38; color: #f36b38; }
    .va-fineprint { font-size: 11px; color: #888; text-align: center; margin-top: 10px; line-height: 1.6; }

    .rm-card-note {
        clear: both; display: flex; align-items: flex-start; gap: 10px; background: #fffaf3;
        border: 1px solid #f6d7c2; border-left: 4px solid #f27906; padding: 12px 14px;
        margin-bottom: 15px; font-size: 13px; color: #555; line-height: 1.7; border-radius: 2px;
    }
    .rm-card-note i { color: #f27906; font-size: 18px; margin-top: 2px; }
    .rm-card-note b { color: #212121; }

    .rm-summary { margin: 30px 0 0 70px; width: 306px; max-width: 100%; }
    .rm-summary .form-group { margin-bottom: 0; background: #f2f2f2; padding: 0; position: relative; }
    .rm-summary .form-group:after { content: ""; display: table; clear: both; }
    .rm-summary .col-md-12, .rm-summary .col-md-11 { float: none !important; width: auto !important; }
    .rm-summary #totalAmoutToPay { margin: 10px; padding: 8px; background: #fff; }
    .rm-summary #instructionTitle h5 { font-size: 14px; font-weight: 700; line-height: 1.5; margin: 0; }

    .rm-processing { text-align: center; font-size: 12px; color: #777; margin-top: 8px; }
    .rm-processing img { width: 16px; height: 16px; vertical-align: middle; margin-left: 4px; }
    .is-processing { opacity: .65; pointer-events: none; }

    .rm-history { margin: 30px 0 10px; padding-top: 24px; border-top: 1px solid #eee; }
    .rm-history h3 { font-size: 18px; font-weight: 700; color: #212121; margin: 0 0 12px; padding: 0; }
    .rm-h-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px; }
    .rm-h-item {
        background: #fff; border: 1px solid #e6e6e6; border-left: 3px solid #006d67;
        border-radius: 2px; padding: 12px 14px; font-size: 13px; line-height: 1.8; color: #444;
    }
    .rm-h-item b { font-family: Consolas, monospace; color: #212121; }
    .rm-h-status {
        font-size: 10.5px; font-weight: 700; padding: 3px 8px; border-radius: 20px;
        background: #e7f5f1; color: #006d67; letter-spacing: .5px; white-space: nowrap;
    }

    #toast {
        position: fixed; top: 18px; right: 18px; z-index: 3000; display: flex; flex-direction: column;
        gap: 10px; max-width: min(380px, calc(100vw - 32px));
    }
    .toast-item {
        background: #1f2937; color: #fff; padding: 12px 15px; border-radius: 4px; font-size: 13px;
        line-height: 1.6; border-left: 4px solid #006d67; font-family: "Open Sans", Arial, sans-serif;
        box-shadow: 0 12px 30px rgba(0,0,0,.2); animation: rmSlide .25s ease;
    }
    .toast-item.error { border-left-color: #e42c3e; }
    @keyframes rmSlide { from { transform: translateX(20px); opacity: 0; } to { transform: none; opacity: 1; } }

    .rm-modal-bg {
        position: fixed; inset: 0; background: rgba(15,23,42,.58); display: none;
        place-items: center; padding: 18px; z-index: 3000;
    }
    .rm-modal-bg.show { display: grid; }
    .rm-modal {
        background: #fff; border-radius: 6px; max-width: 480px; width: 100%; padding: 28px;
        text-align: center; font-family: "Open Sans", Arial, sans-serif; max-height: 92vh; overflow: auto;
        box-shadow: 0 24px 60px rgba(0,0,0,.28); animation: rmPop .25s ease;
    }
    @keyframes rmPop { from { transform: scale(.95) translateY(8px); opacity: 0; } to { transform: none; opacity: 1; } }
    .rm-check {
        width: 64px; height: 64px; border-radius: 50%; background: #e7f5f1; border: 2px solid #006d67;
        color: #006d67; font-size: 28px; display: flex; align-items: center; justify-content: center;
        margin: 0 auto 14px;
    }
    .rm-modal h3 { font-size: 20px; font-weight: 700; color: #212121; margin: 0 0 6px; padding: 0; }
    .rm-modal p { color: #777; font-size: 13px; line-height: 1.7; margin: 0 0 16px; }
    .rm-receipt {
        background: #f7f7f7; border: 1px solid #e6e6e6; border-radius: 4px; padding: 12px 14px;
        text-align: left; font-size: 13px; line-height: 1.7; margin-bottom: 16px; color: #444;
    }
    .rm-receipt div { display: flex; justify-content: space-between; gap: 10px; padding: 4px 0; border-bottom: 1px solid #eee; }
    .rm-receipt div:last-child { border-bottom: 0; }
    .rm-receipt span { color: #888; flex-shrink: 0; }
    .rm-receipt b { font-weight: 700; text-align: right; word-break: break-word; color: #212121; }
    .rm-btn-row { display: flex; gap: 10px; }
    .rm-btn-row button {
        flex: 1; padding: 11px 14px; border-radius: 20px; font-weight: 700; font-size: 13px;
        border: 0; cursor: pointer; letter-spacing: .3px; font-family: inherit;
    }
    .rm-btn-print { background: #f36b38; color: #fff; }
    .rm-btn-print:hover { background: #d9541f; }
    .rm-btn-close { background: #f1f1f1; color: #333; }
    .rm-btn-close:hover { background: #e6e6e6; }

    @media (max-width: 991px) {
        .rm-summary { margin: 20px auto 0 !important; width: 306px; }
        #billerName { float: none !important; width: 100% !important; padding-right: 0 !important; text-align: left !important; }
        #billerName h3 { padding-top: 0 !important; font-size: 22px; }
    }
    @media (max-width: 767px) {
        #tabs { padding: 20px 16px 0 !important; border-radius: 16px !important; }
        .rm-method { flex-basis: 100%; }
        .va-acct .num { font-size: 24px; letter-spacing: 2px; }
        .va-row b { max-width: 78%; }
        .rm-summary { max-width: 100%; width: auto; }
        #toast { top: auto; bottom: 14px; left: 12px; right: 12px; max-width: none; }
        .rm-modal { padding: 22px 18px; }
        .rm-btn-row { flex-direction: column; }
    }
</style>
</head>

<body class="wide device-lg">
<div class="wrapper" id="topShowError" style="animation-duration: 1000ms; opacity: 1;">

<header class="remita-site-header">
    <div id="headerLoading" class="remita-site-loading hidden"><span>Loading data, Please wait ...</span></div>
    <nav class="remita-site-nav">
        <a href="https://www.remita.net/" class="remita-site-brand" aria-label="Remita home page">
            <img src="{{ asset('assets/remita/img/remita_logo.svg') }}" alt="Remita logo">
        </a>
        <div class="remita-site-actions">
            <a href="https://www.remita.net/access/sign-up/apps" class="remita-site-action remita-site-action--outline">Register</a>
            <a href="https://login.remita.net/remita/logonScreen.jsp" class="remita-site-action remita-site-action--primary">Login</a>
        </div>
    </nav>
</header>

<section class="no-padding-bottom template-pagetitle">
    <div class="container" style="margin-top: 40px; margin-bottom: 20px">
        <div class="row">
            <div class="col-md-6">
                <h3 style="color: #212121; font-size: 28px; font-weight: 700;" id="pageTitle">Pay a biller</h3>
            </div>
        </div>
    </div>
</section>

<section class="no-padding">
    <div class="container">
        <div class="row" id="main-content">
            <div class="col-md-8">
                <div id="tabs" class="tabs linetriangle triangle-simple" style="border: 1px solid #e0e0e0; border-radius: 28px; padding: 32px 32px 0px 32px;">
                    <ul class="tabs-navigation" id="tabContainer"></ul>
                    <div class="tabs-content" style="border-color: #e0e0e0 !important; padding-left: 0px !important; padding-right: 0px !important; padding-bottom: 0px !important;">
                        <div class="tab-pane active" id="payOnce">
                            <div role="alert" class="text-left alert alert-danger alert-dismissible hidden" id="formError">
                                <button type="button" class="close" onclick="hideFormError()" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <strong><i class="fa fa-warning"></i> Warning!</strong> <span id="errorMsg" style="padding-left: 10px"></span>
                            </div>

                            <div class="col-md-2" style="margin-bottom: 10px">
                                <img id="billerLogo" alt="Biller Logo" class="pull-left hidden" style="max-width: 150px !important; margin-left: 10px !important;">
                            </div>
                            <div id="billerName" class="pull-right col-md-8 text-right" style="padding-right: 10px">
                                <h3 style="margin-bottom: 0px !important; padding-top: 10px !important;">FEDERAL CAPITAL TERRITORY ADMIN</h3>
                                <p class="rm-biller-sub">Department of Land Administration &bull; Payment for fresh application</p>
                            </div>
                            <div class="clearfix"></div>

                            <form id="mainForm" action="#" method="post" onsubmit="return false;">
                                <div class="form-group col-md-12" id="hideWhoDoYouWantToPay">
                                    <label for="whoDoYouWantToPay">Who do you want to pay <span class="red-text"> * </span></label>
                                    <input type="text" class="form-control" name="whoDoYouWantToPay" id="whoDoYouWantToPay" value="Department of Land Administration (FCTA)" readonly style="background-color: #fff;">
                                </div>

                                <div class="form-group col-md-12" id="hidenameOfServiceOrPurpose">
                                    <label for="purpose">Name of service/purpose <span class="red-text"> * </span></label>
                                    <select class="form-control" name="nameOfServiceOrPurpose" id="purpose" data-errlabel="Name of service/purpose" required onchange="updateSummary()">
                                        <option>Payment For Fresh Application</option>
                                        <option>Certificate of Occupancy (C of O)</option>
                                        <option>Land Title Registration</option>
                                        <option>Ground Rent</option>
                                        <option>Survey / Beacon Fee</option>
                                        <option>Deed of Assignment Registration</option>
                                        <option>Land Search / Verification Fee</option>
                                        <option>Change of Ownership / Consent Fee</option>
                                        <option>Other Land Administration Levy</option>
                                    </select>
                                </div>

                                <div class="rrr-pay-row rm-pay-row">
                                    <div class="form-group col-md-6 amount-contianer">
                                        <label for="amount"> Amount To Pay (<span class="setCurrencySign">&#8358;</span>) <span class="red-text"> * </span> </label>
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <span class="setCurrencySign">&#8358;</span>
                                            </div>
                                            <input type="text" class="form-control itemTotal" name="amount" data-errlabel="Amount To Pay" id="amount" value="600,750.00" placeholder="Amount To Pay" required autocomplete="off" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="selectCurrency">Select currency<span class="red-text"> * </span></label>
                                        <select class="form-control set_currency" id="selectCurrency" name="selectCurrency" onchange="onCurrencyChange()">
                                            <option value="">Select currency</option>
                                            <option data-code="NGN" data-curname="Nigeria Naira" data-koboname="Kobo" value="&#8358;" selected>NGN - Nigerian Naira</option>
                                            <option data-code="USD" data-curname="United State Dollar" data-koboname="Cent" value="$">USD - United State Dollar</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="rrr-pay-row rm-pay-row">
                                    <div class="form-group col-md-6">
                                        <label for="fullName">Payer's name <span class="red-text"> * </span></label>
                                        <input type="text" class="form-control" data-errlabel="Payer's name" name="payersFullName" id="fullName" placeholder="Payer's name" required autocomplete="off">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="phone">Payer Phone<span class="red-text"> * </span></label>
                                        <div class="rm-phone-wrap">
                                            <span class="rm-phone-prefix"><span class="ng-flag"></span>+234</span>
                                            <input type="tel" class="form-control phoneInput" id="phone" name="payersPhone" placeholder="Payer Phone" data-errlabel="Payer Phone" autocomplete="off">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="email">Payer Email <span class="red-text"> * </span></label>
                                    <input type="email" id="email" data-errlabel="Payer Email" name="payersEmail" class="form-control email" placeholder="Payer Email" required autocomplete="off">
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="notes">Additional Notes <span style="font-weight: 400; color: #9e9b9b;">(optional)</span></label>
                                    <textarea id="notes" name="notes" class="form-control" rows="2" placeholder="File No, Plot No, District..."></textarea>
                                </div>

                                <div class="form-group col-md-12" id="paymentMethodGroup">
                                    <label>How do you want to pay? <span class="red-text"> * </span></label>
                                    <div class="rm-methods" id="payToggle">
                                        <button type="button" class="rm-method active" data-pay="transfer" onclick="switchMethod('transfer')">
                                            <i class="fa fa-university" aria-hidden="true"></i>
                                            <span><b>Bank Transfer</b><small>Pay into the dedicated account below</small></span>
                                            <i class="fa fa-check-circle rm-method-check" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="rm-method" data-pay="card" onclick="switchMethod('card')">
                                            <i class="fa fa-credit-card" aria-hidden="true"></i>
                                            <span><b>Card</b><small>Visa, Mastercard &amp; Verve via Paystack</small></span>
                                            <i class="fa fa-check-circle rm-method-check" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-md-12" id="cardPayWrap" style="display: none;">
                                    <div class="rm-card-note">
                                        <i class="fa fa-lock" aria-hidden="true"></i>
                                        <div><b>Secure card checkout via Paystack</b><br>Click Submit to open the Paystack payment window. Your card details never touch our server.</div>
                                    </div>
                                </div>

                                <div class="col-md-12" id="transferBox">
                                    <div class="va-head">
                                        <h3><i class="fa fa-university" aria-hidden="true"></i> Bank Transfer</h3>
                                        <span class="va-live">Permanent Fixed Account</span>
                                        <span class="va-timer">No Expiry</span>
                                    </div>
                                    <div class="va-body">
                                        <div class="va-bank">
                                            <div class="va-bank-logo" id="vaBankLogo">T</div>
                                            <div>
                                                <small>Receiving Bank</small>
                                                <b id="vaBankName">Titan Bank — Paystack-Titan</b>
                                            </div>
                                        </div>

                                        <div class="va-acct">
                                            <small>Account Number</small>
                                            <div class="num" id="vaNumber">9652097089</div>
                                            <button type="button" class="copy-btn" onclick="copyVA('number')">Copy Account Number</button>
                                        </div>

                                        <div class="va-rows">
                                            <div class="va-row"><span>Account Name</span><b id="vaName">LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA</b></div>
                                            <div class="va-row"><span>Bank</span><b><span id="vaBankName2">Titan Bank — Paystack-Titan</span><button type="button" class="copy-inline" onclick="copyVA('bank')">Copy</button></b></div>
                                            <div class="va-row"><span>Amount to Send</span><b><span id="vaAmount">&#8358;602,750.00</span><button type="button" class="copy-inline" onclick="copyVA('amount')">Copy</button></b></div>
                                            <div class="va-row"><span>Narration / RRR</span><b><span id="vaNarr">3100-4578-9021</span><button type="button" class="copy-inline" onclick="copyVA('narr')">Copy</button></b></div>
                                        </div>

                                        <div class="va-note">
                                            Send <b>exactly <span id="vaAmount2">&#8358;602,750.00</span></b> from any bank app to <b>9652097089 &ndash; Titan Bank</b>.
                                            Use <b><span id="vaNarr2">3100-4578-9021</span></b> as the narration so your payment can be matched.
                                            This is a permanent fixed account; the same number is used for every payment.
                                        </div>

                                        <div class="va-actions">
                                            <button type="button" class="btn-confirm" onclick="confirmTransfer()">I Have Sent It</button>
                                            <button type="button" class="btn-refresh" onclick="generateRRR()">Generate New RRR</button>
                                        </div>
                                        <div class="va-fineprint">
                                            Fixed Paystack Dedicated Virtual Account: 9652097089 &bull; Titan Bank &bull; LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group col-md-12" style="padding: 0 !important;">
                                    <div style="margin-top: 2rem;">
                                        <span>
                                            By clicking <span style="font-weight: bold;">Submit</span> you agree to our
                                            <a href="https://remita.net/legal/terms" target="_blank" rel="noopener noreferrer" style="font-weight: bold; color: #f3661d;">Terms and Conditions</a>
                                            and <a href="https://remita.net/legal/policy" target="_blank" rel="noopener noreferrer" style="font-weight: bold; color: #f3661d;">Privacy Policy</a>
                                        </span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; width: 100%; column-gap: 16px;">
                                        <button type="button" id="formReset" class="button large effect fill-horizontal" onclick="resetForm()" style="border-color: #f36b38 !important; flex: 1; text-align: center; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 20px; text-transform: none; margin: 0; padding: 0 16px;"><span style="color: #f36b38 !important;">Reset</span></button>
                                        <button type="button" id="submit" class="button green large fill-horizontal effect" onclick="submitPayment()" style="flex: 1; text-align: center; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 20px; background-color: #f36b38; border-color: #f36b38; text-transform: none; margin: 0; padding: 0 16px;"><span style="color: #fff !important;">Submit</span></button>
                                    </div>
                                    <div class="rm-processing hidden" id="processingInvoice">Processing... <img src="{{ asset('assets/remita/img/loading.gif') }}" alt=""></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div id="summaryPanel" class="rm-summary">
                    <div class="form-group" style="background: #f2f2f2; padding: 0px !important;">
                        <div id="instructionTitle" class="text-center" style="background: #f27906; padding: 15px;">
                            <h5 style="color: #fff !important; margin-bottom: 0px; letter-spacing: 5px;">PAYMENT SUMMARY</h5>
                        </div>
                        <div class="col-md-12" id="subTotal" style="padding: 15px; font-size: 15px; font-weight: bold;">
                            <span class="setCurrencySign">&#8358;</span> <span id="subTotalSpan" style="padding-top: 10px;">600,750.00</span>
                            <div style="border-top: 1px solid #eae7e7">
                                <span style="font-size: 11px; color: #9e9b9b !important; letter-spacing: 2px; text-transform: uppercase;">
                                    Amount( <span class="setCurrencySign" style="font-size: 11px; color: #9e9b9b !important; letter-spacing: 2px;">&#8358;</span> )
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12" id="serviceCharge" style="padding: 0px 15px 12px; font-size: 15px; font-weight: bold;">
                            <span class="setCurrencySign" style="color: #f27906 !important;">&#8358;</span>
                            <span class="serviceCharge" style="padding-top: 10px; color: #f27906 !important;">2,000.00</span>
                            <div style="border-top: 1px solid #eae7e7">
                                <span style="font-size: 11px; color: #9e9b9b !important; letter-spacing: 2px; text-transform: uppercase;">
                                    Service Charge ( <span class="setCurrencySign" style="font-size: 11px; color: #9e9b9b !important; letter-spacing: 2px;">&#8358;</span> )
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12" id="serviceVATFEE" style="padding: 0px 15px 12px; font-size: 15px; font-weight: bold;">
                            <span class="setCurrencySign" style="color: #f27906 !important;">&#8358;</span>
                            <span class="serviceVATFEE" style="padding-top: 10px; color: #f27906 !important;">0.00</span>
                            <div style="border-top: 1px solid #eae7e7">
                                <span style="font-size: 11px; color: #9e9b9b !important; letter-spacing: 2px; text-transform: uppercase;">
                                    SERVICE VAT FEE ( <span class="setCurrencySign" style="font-size: 11px; color: #9e9b9b !important; letter-spacing: 2px;">&#8358;</span> )
                                </span>
                            </div>
                        </div>
                        <div class="col-md-11" id="totalAmoutToPay" style="font-size: 25px; font-weight: bold; background: #fff; margin: 10px;">
                            <span class="setCurrencySign" style="color: #006d67 !important;">&#8358;</span>
                            <span style="padding-top: 10px; color: #006d67 !important;" class="totalAmoutToPay">602,750.00</span>
                            <span style="float: right; font-size: 15px;"><i class="fa fa-check-circle-o" style="color: #006d67 !important;" aria-hidden="true"></i></span>
                            <div style="border-top: 1px solid #eae7e7">
                                <span style="font-size: 11px; color: #9e9b9b !important; letter-spacing: 2px; text-transform: uppercase;">
                                    TOTAL AMOUNT ( <span class="setCurrencySign" style="font-size: 11px; color: #9e9b9b !important; letter-spacing: 2px;">&#8358;</span> )
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12" id="amountInWords" style="padding: 15px; font-size: 13px;">
                            <span id="output" style="color: #c5212b !important; font-style: italic; padding-top: 10px;">Six Hundred And Two Thousand, Seven Hundred And Fifty Naira Only</span>
                            <div style="border-top: 1px solid #eae7e7">
                                <span style="font-size: 11px; color: #9e9b9b !important; letter-spacing: 2px; text-transform: uppercase;">
                                    AMOUNT IN WORDS ( <span class="setCurrencySign" style="font-size: 11px; color: #9e9b9b !important; letter-spacing: 2px;">&#8358;</span> )
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container" id="historySection" style="display: none;">
        <div class="row">
            <div class="col-md-12">
                <div class="rm-history">
                    <h3>Recent Transactions</h3>
                    <div class="rm-h-list" id="historyList"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="remita-site-footer">
    <div class="remita-site-container">
        <div class="remita-site-grid">
            <div>
                <a href="https://www.remita.net/" class="remita-site-logo" aria-label="Remita home page">
                    <img src="{{ asset('assets/remita/img/remita_logo.svg') }}" alt="Remita logo">
                </a>
                <p class="remita-site-address">Plot B22 Chief Yesufu Abiodun Road, Oniru Victoria Island, Lagos, Nigeria</p>
                <p class="remita-site-email">info@remita.net</p>

                <ul class="remita-site-marks">
                    <li>
                        <div class="remita-site-mark"><img src="{{ asset('assets/remita/img/cbn.svg') }}" alt="Central Bank of Nigeria logo" loading="lazy"></div>
                        <span>Licensed by the Central bank of Nigeria</span>
                    </li>
                    <li>
                        <div class="remita-site-mark"><img src="{{ asset('assets/remita/img/iso.svg') }}" alt="ISO certification logo" loading="lazy"></div>
                        <span>Our processes meet internationally recognized standards for quality and consistency.</span>
                    </li>
                    <li>
                        <div class="remita-site-mark"><img src="{{ asset('assets/remita/img/pci-dss.svg') }}" alt="PCI-DSS compliance logo" loading="lazy"></div>
                        <span>Our organisation conforms to the Payment Card Industry Data Security Standard (PCI-DSS).</span>
                    </li>
                    <li>
                        <div class="remita-site-mark"><img src="{{ asset('assets/remita/img/ndpr-logo.png') }}" alt="Nigeria Data Protection Regulation logo" loading="lazy"></div>
                        <span>Nigeria Data Protection Regulation - NDPR audit compliant</span>
                    </li>
                </ul>

                <ul class="remita-site-social">
                    <li><a href="https://web.facebook.com/RemitaNet" target="_blank" rel="noopener noreferrer" aria-label="Remita on Facebook"><img src="{{ asset('assets/remita/img/facebook.svg') }}" alt="Facebook logo" loading="lazy"></a></li>
                    <li><a href="https://www.instagram.com/remitanet/" target="_blank" rel="noopener noreferrer" aria-label="Remita on Instagram"><img src="{{ asset('assets/remita/img/instagram.svg') }}" alt="Instagram logo" loading="lazy"></a></li>
                    <li><a href="https://www.linkedin.com/company/remitanet/" target="_blank" rel="noopener noreferrer" aria-label="Remita on LinkedIn"><img src="{{ asset('assets/remita/img/linkedin.svg') }}" alt="LinkedIn logo" loading="lazy"></a></li>
                    <li><a href="https://www.youtube.com/@RemitaNETNg" target="_blank" rel="noopener noreferrer" aria-label="Remita on YouTube"><img src="{{ asset('assets/remita/img/youtube.svg') }}" alt="YouTube logo" loading="lazy"></a></li>
                    <li><a href="https://x.com/RemitaNET" target="_blank" rel="noopener noreferrer" aria-label="Remita on X"><img src="{{ asset('assets/remita/img/twitter.svg') }}" alt="X logo" loading="lazy"></a></li>
                </ul>

                <p class="remita-site-copyright">
                    &copy; <span id="js-copy-right">{{ date('Y') }}</span> RPSL<br>
                    Remita Payment Services Limited
                </p>
            </div>

            <div>
                <h2 class="remita-site-heading">Organisations</h2>
                <ul class="remita-site-links">
                    <li><a href="https://www.remita.net/sme">Small-Medium Enterprises</a></li>
                    <li><a href="https://www.remita.net/businesses">Large Enterprises</a></li>
                    <li><a href="https://www.remita.net/financial-institutions">Financial Institutions</a></li>
                    <li><a href="https://www.remita.net/fintechs-and-aggregators">Fintechs &amp; Aggregators</a></li>
                    <li><a href="https://www.remita.net/public-sector">Public Sector</a></li>
                    <li><a href="https://www.remita.net/religious-organizations">For Churches &amp; NGOs</a></li>
                </ul>
                <h2 class="remita-site-heading">Partners</h2>
                <ul class="remita-site-links">
                    <li><a href="https://www.remita.net/financial-institutions">Financial Institutions</a></li>
                    <li><a href="https://www.remita.net/public-sector">Public Sector</a></li>
                    <li><a href="https://www.remita.net/agent-centa">Agency Banking</a></li>
                </ul>
                <h2 class="remita-site-heading">Others we serve</h2>
                <ul class="remita-site-links">
                    <li><a href="https://www.remita.net/individuals">Individuals</a></li>
                    <li><a href="https://api.remita.net/" target="_blank" rel="noopener noreferrer">Developers</a></li>
                </ul>
            </div>

            <div>
                <h2 class="remita-site-heading">What We Offer</h2>
                <ul class="remita-site-links">
                    <li><a href="https://www.remita.net/payments">Payments</a></li>
                    <li><a href="https://www.remita.net/receive-payments">Collections</a></li>
                    <li><a href="https://www.remita.net/remita-connect">API Services</a></li>
                    <li><a href="https://www.remita.net/agent-centa">Agency Banking</a></li>
                    <li><a href="https://www.remita.net/data-services">Data Referencing</a></li>
                    <li><a href="https://www.remita.net/vas">Value-Added Services (VAS)</a></li>
                </ul>
                <h2 class="remita-site-heading">Support</h2>
                <ul class="remita-site-links">
                    <li><a href="https://www.remita.net/contact-us/contact#faq-section">How Tos</a></li>
                    <li><a href="https://www.remita.net/pricing">Pricing</a></li>
                    <li><a href="https://www.remita.net/policies/terms-and-agreement">Terms &amp; Conditions</a></li>
                    <li><a href="https://www.remita.net/policies/privacy-policy">Privacy Policy</a></li>
                </ul>
            </div>

            <div>
                <h2 class="remita-site-heading">Who We Are</h2>
                <ul class="remita-site-links">
                    <li><a href="https://www.remita.net/about-us">Our Company</a></li>
                    <li><a href="https://www.remita.net/contact-us/contact">Contact Us</a></li>
                    <li><a href="https://www.remita.net/careers">Careers at Remita</a></li>
                    <li><a href="https://blog.remita.net/" target="_blank" rel="noopener noreferrer">CEO&rsquo;s Personal Letter</a></li>
                </ul>
                <h2 class="remita-site-heading">Blog</h2>
                <ul class="remita-site-links">
                    <li><a href="https://blog.remita.net/" target="_blank" rel="noopener noreferrer">Blog</a></li>
                    <li><a href="https://blog.remita.net/" target="_blank" rel="noopener noreferrer">Featured</a></li>
                    <li><a href="https://blog.remita.net/category/product-updates/" target="_blank" rel="noopener noreferrer">Product Updates</a></li>
                    <li><a href="https://blog.remita.net/category/engineering-design/" target="_blank" rel="noopener noreferrer">Engineering &amp; Design</a></li>
                    <li><a href="https://blog.remita.net/category/news/" target="_blank" rel="noopener noreferrer">Company News</a></li>
                    <li><a href="https://blog.remita.net/category/life-at-remita/" target="_blank" rel="noopener noreferrer">Life at Remita</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<div style="display: none;">
    <span id="displayAmount">&#8358;600,750.00</span>
    <span id="rrrNum">3100-4578-9021</span>
    <span id="sumName">&mdash;</span>
    <span id="sumPurpose">Payment For Fresh Application</span>
    <span id="sumFee">&#8358;2,000.00</span>
    <span id="sumTotal">&#8358;602,750.00</span>
    <span id="secureText"></span>
</div>

<div id="toast"></div>

<div class="rm-modal-bg" id="successModal">
    <div class="rm-modal">
        <div class="rm-check"><i class="fa fa-check" aria-hidden="true"></i></div>
        <h3>Payment Successful!</h3>
        <p>Your Remita RRR has been paid via Paystack. Save your receipt below.</p>
        <div class="rm-receipt" id="receiptBox"></div>
        <div class="rm-btn-row">
            <button type="button" class="rm-btn-print" onclick="window.print()">Print Receipt</button>
            <button type="button" class="rm-btn-close" onclick="closeModal()">Done</button>
        </div>
    </div>
</div>

</div>

<script>
    var PAYSTACK_PUBLIC_KEY = @json($paystackPublicKey);

    var FIXED_AMOUNT = 600750;

    var FIXED_VIRTUAL_ACCOUNT = {
        number: "9652097089",
        bank: "Titan Bank — Paystack-Titan",
        logo: "T",
        name: "LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA"
    };

    var selectedMethod = "transfer";

    function fmt(n) {
        return Number(n || 0).toLocaleString("en-NG", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function naira(n) {
        return "₦" + fmt(n);
    }

    function paystackFee(amount) {
        return Math.min(Math.round(amount * 0.015), 2000);
    }

    function getAmount() {
        return FIXED_AMOUNT;
    }

    function numberToWords(num) {
        var ones = ["", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eighteen", "Nineteen"];
        var tens = ["", "", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"];

        function belowThousand(n) {
            var s = "";
            if (n >= 100) {
                s += ones[Math.floor(n / 100)] + " Hundred";
                n = n % 100;
                if (n) {
                    s += " And ";
                }
            }
            if (n >= 20) {
                s += tens[Math.floor(n / 10)];
                if (n % 10) {
                    s += "-" + ones[n % 10];
                }
            } else if (n > 0) {
                s += ones[n];
            }
            return s;
        }

        num = Math.floor(Math.abs(Number(num) || 0));
        if (num === 0) {
            return "Zero Naira Only";
        }

        var units = [
            { value: 1000000000, label: "Billion" },
            { value: 1000000, label: "Million" },
            { value: 1000, label: "Thousand" }
        ];
        var parts = [];
        for (var i = 0; i < units.length; i++) {
            if (num >= units[i].value) {
                var q = Math.floor(num / units[i].value);
                parts.push(belowThousand(q) + " " + units[i].label);
                num = num % units[i].value;
            }
        }
        if (num > 0) {
            parts.push(belowThousand(num));
        }
        return parts.join(", ") + " Naira Only";
    }

    function showFormError(message) {
        var box = document.getElementById("formError");
        var msg = document.getElementById("errorMsg");
        if (!box || !msg) {
            return;
        }
        msg.textContent = message;
        box.classList.remove("hidden");
        if (box.scrollIntoView) {
            box.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    }

    function hideFormError() {
        var box = document.getElementById("formError");
        if (box) {
            box.classList.add("hidden");
        }
    }

    function toast(message, isError) {
        var box = document.getElementById("toast");
        if (!box) {
            return;
        }
        var d = document.createElement("div");
        d.className = "toast-item" + (isError ? " error" : "");
        d.textContent = message;
        box.appendChild(d);
        setTimeout(function () {
            d.style.transition = "opacity .4s";
            d.style.opacity = "0";
            setTimeout(function () { d.remove(); }, 400);
        }, 3800);
    }

    function escapeHtml(s) {
        return String(s || "").replace(/[&<>"']/g, function (m) {
            return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[m];
        });
    }

    function renderFixedAccount() {
        var number = document.getElementById("vaNumber");
        var bank = document.getElementById("vaBankName");
        var bank2 = document.getElementById("vaBankName2");
        var logo = document.getElementById("vaBankLogo");
        var name = document.getElementById("vaName");
        if (number) { number.textContent = FIXED_VIRTUAL_ACCOUNT.number; }
        if (bank) { bank.textContent = FIXED_VIRTUAL_ACCOUNT.bank; }
        if (bank2) { bank2.textContent = FIXED_VIRTUAL_ACCOUNT.bank; }
        if (logo) { logo.textContent = FIXED_VIRTUAL_ACCOUNT.logo; }
        if (name) { name.textContent = FIXED_VIRTUAL_ACCOUNT.name; }
        syncVAAmounts();
    }

    function syncVAAmounts() {
        var amount = getAmount();
        var total = amount + paystackFee(amount);
        var t = naira(total);
        var vaA = document.getElementById("vaAmount");
        var vaA2 = document.getElementById("vaAmount2");
        if (vaA) { vaA.textContent = t; }
        if (vaA2) { vaA2.textContent = t; }
        var rrrEl = document.getElementById("rrrNum");
        var rrr = rrrEl ? rrrEl.textContent.trim() : "";
        var vaN = document.getElementById("vaNarr");
        var vaN2 = document.getElementById("vaNarr2");
        if (vaN) { vaN.textContent = rrr; }
        if (vaN2) { vaN2.textContent = rrr; }
    }

    function updateSummary() {
        var amount = getAmount();
        var fee = paystackFee(amount);
        var total = amount + fee;
        var setText = function (id, value) {
            var el = document.getElementById(id);
            if (el) { el.textContent = value; }
        };

        setText("subTotalSpan", fmt(amount));
        setText("displayAmount", naira(amount));
        setText("sumFee", naira(fee));
        setText("sumTotal", naira(total));

        var serviceCharge = document.querySelector("#serviceCharge .serviceCharge");
        if (serviceCharge) { serviceCharge.textContent = fmt(fee); }
        var vat = document.querySelector("#serviceVATFEE .serviceVATFEE");
        if (vat) { vat.textContent = "0.00"; }
        var totalEl = document.querySelector("#totalAmoutToPay .totalAmoutToPay");
        if (totalEl) { totalEl.textContent = fmt(total); }
        var words = document.getElementById("output");
        if (words) { words.textContent = numberToWords(total); }

        var nameEl = document.getElementById("fullName");
        setText("sumName", (nameEl && nameEl.value.trim()) || "—");
        var purposeEl = document.getElementById("purpose");
        setText("sumPurpose", purposeEl ? purposeEl.value : "Payment For Fresh Application");

        syncVAAmounts();
    }

    function switchMethod(method, silent) {
        var m = method === "card" ? "card" : "transfer";
        var changed = m !== selectedMethod;
        selectedMethod = m;
        var isTransfer = m === "transfer";

        var buttons = document.querySelectorAll("#payToggle .rm-method");
        for (var i = 0; i < buttons.length; i++) {
            buttons[i].classList.toggle("active", buttons[i].getAttribute("data-pay") === m);
        }

        var tb = document.getElementById("transferBox");
        if (tb) { tb.classList.toggle("show", isTransfer); }
        var cp = document.getElementById("cardPayWrap");
        if (cp) { cp.style.display = isTransfer ? "none" : "block"; }

        var secure = document.getElementById("secureText");
        if (secure) {
            secure.innerHTML = isTransfer
                ? "Transfer to fixed account <b>9652097089 &bull; Titan Bank</b>. Name: <b>LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA</b>."
                : "Card payments via <b>Paystack Popup</b>. Your card details never touch our server.";
        }

        if (isTransfer) {
            renderFixedAccount();
        }

        if (!silent && changed) {
            toast(isTransfer
                ? "Bank transfer selected — send to 9652097089 (Titan Bank)"
                : "Card selected — Paystack secure popup will open when you click Submit");
        }
    }

    function onCurrencyChange() {
        var sel = document.getElementById("selectCurrency");
        if (sel && sel.value !== "₦") {
            sel.value = "₦";
            toast("Only NGN (Nigerian Naira) is supported for this payment.", true);
        }
        updateSummary();
    }

    function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }
        return new Promise(function (resolve, reject) {
            var ta = document.createElement("textarea");
            ta.value = text;
            ta.style.position = "fixed";
            ta.style.opacity = "0";
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            try {
                document.execCommand("copy") ? resolve() : reject(new Error("copy failed"));
            } catch (e) {
                reject(e);
            }
            document.body.removeChild(ta);
        });
    }

    function copyVA(which) {
        var txt = "";
        if (which === "number") { txt = document.getElementById("vaNumber").textContent.trim(); }
        if (which === "bank") { txt = document.getElementById("vaBankName").textContent.trim(); }
        if (which === "amount") { txt = naira(getAmount() + paystackFee(getAmount())); }
        if (which === "narr") { txt = document.getElementById("vaNarr").textContent.trim(); }
        if (which === "all") {
            txt = "Bank: " + document.getElementById("vaBankName").textContent.trim() + "\n" +
                "Account Number: " + document.getElementById("vaNumber").textContent.trim() + "\n" +
                "Account Name: " + FIXED_VIRTUAL_ACCOUNT.name + "\n" +
                "Amount: " + naira(getAmount() + paystackFee(getAmount())) + "\n" +
                "Narration/RRR: " + document.getElementById("vaNarr").textContent.trim();
        }
        copyText(txt).then(function () {
            toast("Copied: " + txt);
        }).catch(function () {
            toast("Copy failed — long-press to copy", true);
        });
    }

    function generateRRR(silent) {
        var r = [];
        for (var i = 0; i < 3; i++) {
            r.push(Math.floor(1000 + Math.random() * 9000));
        }
        var rrr = r.join("-");
        var rrrEl = document.getElementById("rrrNum");
        if (rrrEl) { rrrEl.textContent = rrr; }
        var vaN = document.getElementById("vaNarr");
        var vaN2 = document.getElementById("vaNarr2");
        if (vaN) { vaN.textContent = rrr; }
        if (vaN2) { vaN2.textContent = rrr; }
        if (!silent) {
            toast("New RRR generated: " + rrr);
        }
        return rrr;
    }

    function validate(silent) {
        var name = document.getElementById("fullName").value.trim();
        var email = document.getElementById("email").value.trim();
        var phone = document.getElementById("phone").value.trim();
        var currency = document.getElementById("selectCurrency");

        var fail = function (message) {
            if (!silent) {
                showFormError(message);
                toast(message, true);
            }
            return false;
        };

        if (name.length < 3) {
            return fail("Please enter payer's name");
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            return fail("Enter a valid email address");
        }
        if (phone.replace(/\D/g, "").length < 7) {
            return fail("Enter a valid phone number");
        }
        if (currency && currency.value !== "₦") {
            return fail("Only NGN (Nigerian Naira) is supported for this payment.");
        }

        hideFormError();
        return true;
    }

    function confirmTransfer() {
        if (!validate()) {
            return;
        }
        var name = document.getElementById("fullName").value.trim();
        var email = document.getElementById("email").value.trim();
        var phone = document.getElementById("phone").value.trim();
        var purpose = document.getElementById("purpose").value;
        var notes = document.getElementById("notes").value.trim();
        var rrr = document.getElementById("rrrNum").textContent.trim();
        var amount = getAmount() + paystackFee(getAmount());
        var ref = "TRF-" + Date.now() + "-" + Math.floor(Math.random() * 100000);
        onPaymentSuccess({ reference: ref, channel: "transfer" }, {
            name: name,
            email: email,
            phone: phone,
            purpose: purpose,
            notes: "Transfer to " + FIXED_VIRTUAL_ACCOUNT.bank + " " + FIXED_VIRTUAL_ACCOUNT.number,
            rrr: rrr,
            amount: amount,
            ref: ref,
            channelLabel: "Bank Transfer — " + FIXED_VIRTUAL_ACCOUNT.bank + " • " + FIXED_VIRTUAL_ACCOUNT.name
        });
    }

    function payWithPaystack() {
        if (!validate()) {
            return;
        }
        if (typeof PaystackPop === "undefined") {
            showFormError("Paystack could not be loaded. Please check your internet connection and try again.");
            toast("Paystack script not loaded. Check internet.", true);
            return;
        }

        var name = document.getElementById("fullName").value.trim();
        var email = document.getElementById("email").value.trim();
        var phone = document.getElementById("phone").value.trim();
        var purpose = document.getElementById("purpose").value;
        var notes = document.getElementById("notes").value.trim();
        var rrr = document.getElementById("rrrNum").textContent.trim();
        var amount = getAmount();
        var kobo = Math.round(amount * 100);
        var ref = "RMTA-" + Date.now() + "-" + Math.floor(Math.random() * 100000);
        var submitBtn = document.getElementById("submit");

        if (submitBtn) {
            submitBtn.classList.add("is-processing");
        }

        var handler = PaystackPop.setup({
            key: PAYSTACK_PUBLIC_KEY,
            email: email,
            amount: kobo,
            currency: "NGN",
            ref: ref,
            metadata: {
                custom_fields: [
                    { display_name: "Payer Name", variable_name: "payer_name", value: name },
                    { display_name: "Phone", variable_name: "phone", value: phone },
                    { display_name: "RRR", variable_name: "rrr", value: rrr },
                    { display_name: "Purpose", variable_name: "purpose", value: purpose },
                    { display_name: "Notes", variable_name: "notes", value: notes },
                    { display_name: "Channel", variable_name: "channel", value: "card" }
                ]
            },
            channels: ["card"],
            label: "Remita RRR " + rrr,
            onClose: function () {
                if (submitBtn) {
                    submitBtn.classList.remove("is-processing");
                }
                toast("Payment popup closed — no charge made.", true);
            },
            callback: function (response) {
                if (submitBtn) {
                    submitBtn.classList.remove("is-processing");
                }
                onPaymentSuccess(response, {
                    name: name,
                    email: email,
                    phone: phone,
                    purpose: purpose,
                    notes: notes,
                    rrr: rrr,
                    amount: amount,
                    ref: response.reference || ref
                });
            }
        });

        handler.openIframe();
    }

    function submitPayment() {
        if (selectedMethod === "card") {
            payWithPaystack();
        } else {
            confirmTransfer();
        }
    }

    function onPaymentSuccess(resp, data) {
        var channel = data.channelLabel || "Card via Paystack";
        var receiptHtml =
            "<div><span>RRR</span><b>" + escapeHtml(data.rrr) + "</b></div>" +
            "<div><span>Paystack Ref</span><b>" + escapeHtml(data.ref) + "</b></div>" +
            "<div><span>Channel</span><b>" + escapeHtml(channel) + "</b></div>" +
            "<div><span>Payer</span><b>" + escapeHtml(data.name) + "</b></div>" +
            "<div><span>Email</span><b>" + escapeHtml(data.email) + "</b></div>" +
            "<div><span>Purpose</span><b>" + escapeHtml(data.purpose) + "</b></div>" +
            "<div><span>Amount Paid</span><b>" + naira(data.amount) + "</b></div>" +
            "<div><span>Status</span><b style=\"color:#006d67\">SUCCESS &check;</b></div>" +
            "<div><span>Date</span><b>" + new Date().toLocaleString() + "</b></div>";

        document.getElementById("receiptBox").innerHTML = receiptHtml;
        document.getElementById("successModal").classList.add("show");

        try {
            var h = JSON.parse(localStorage.getItem("remita_payments") || "[]");
            if (!Array.isArray(h)) {
                h = [];
            }
            h.unshift({
                ref: data.ref,
                rrr: data.rrr,
                name: data.name,
                amount: data.amount,
                date: new Date().toISOString()
            });
            localStorage.setItem("remita_payments", JSON.stringify(h.slice(0, 12)));
            renderHistory();
        } catch (e) {}

        toast("Payment successful! Ref: " + data.ref);
        generateRRR(true);
    }

    function closeModal() {
        document.getElementById("successModal").classList.remove("show");
    }

    function resetForm() {
        document.getElementById("fullName").value = "";
        document.getElementById("phone").value = "";
        document.getElementById("email").value = "";
        document.getElementById("notes").value = "";
        document.getElementById("purpose").selectedIndex = 0;
        document.getElementById("selectCurrency").value = "₦";
        selectedMethod = "";
        switchMethod("transfer", true);
        hideFormError();
        updateSummary();
        toast("Form reset");
    }

    function renderHistory() {
        var section = document.getElementById("historySection");
        var box = document.getElementById("historyList");
        if (!section || !box) {
            return;
        }
        var h = [];
        try {
            h = JSON.parse(localStorage.getItem("remita_payments") || "[]");
        } catch (e) {
            h = [];
        }
        if (!Array.isArray(h) || !h.length) {
            section.style.display = "none";
            box.innerHTML = "";
            return;
        }
        section.style.display = "block";
        box.innerHTML = h.map(function (t) {
            return "<div class=\"rm-h-item\">" +
                "<div style=\"display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px\"><b>" + escapeHtml(t.ref) + "</b><span class=\"rm-h-status\">SUCCESS</span></div>" +
                "<div>RRR: <b>" + escapeHtml(t.rrr) + "</b></div>" +
                "<div>" + escapeHtml(t.name) + " &bull; " + naira(t.amount) + "</div>" +
                "<div style=\"color:#888;font-size:11.5px\">" + new Date(t.date).toLocaleString() + "</div>" +
                "</div>";
        }).join("");
    }

    document.getElementById("fullName").addEventListener("input", updateSummary);

    (function () {
        var el = document.getElementById("js-copy-right");
        if (el) {
            el.textContent = new Date().getFullYear();
        }
    })();

    updateSummary();
    renderFixedAccount();
    renderHistory();
    switchMethod("transfer", true);
</script>
</body>
</html>
