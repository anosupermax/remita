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
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<style>
    .wrapper { background-color: #ffffff !important; }
    .rm-biller-sub { margin: 2px 0 0; padding: 0; color: #9e9b9b; font-size: 12.5px; font-weight: 600; letter-spacing: .3px; line-height: 1.6; }
    .rm-autocomplete { position: relative; width: 100%; }
    .rm-autocomplete-container { left: 0; top: 100%; position: absolute; width: 100%; z-index: 60; display: none; }
    .rm-autocomplete-container.open { display: block; }
    .rm-autocomplete-container ul {
        background: #ffffff; border-top: 1px dotted #cccccc; margin: 0; padding: 0; list-style: none; position: relative; top: -1px;
    }
    .rm-autocomplete-container ul li {
        background: #ffffff; border: 1px solid #cccccc; border-width: 0 1px; display: block; font-size: 14px;
        font-weight: 400; padding: 4px 12px; line-height: 1.7; color: #333333;
    }
    .rm-autocomplete-container ul li:last-child { border-radius: 0 0 2px 2px; border-width: 0 1px 1px; }
    .rm-autocomplete-container ul li.selected { background: #ebebeb; cursor: pointer; }
    .rm-autocomplete-container ul li div { display: block; font-weight: 400; word-break: break-all; }
    .rm-autocomplete-container ul li b { font-weight: 700; }
    .rm-turnstile { min-height: 65px; }
    .rm-turnstile-test { height: 51px !important; min-height: 51px !important; overflow: hidden !important; }
    .rm-captcha-error { display: block; color: #ff0b0b; font-size: 12px; margin-top: 4px; line-height: 1.5; }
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
    .btn-confirm i { margin-right: 6px; }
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

    .rm-processing { text-align: center; font-size: 12px; color: #777; margin-top: 8px; }
    .rm-processing img { width: 16px; height: 16px; vertical-align: middle; margin-left: 4px; }
    .is-processing { opacity: .65; pointer-events: none; }
    .rm-spinner {
        width: 15px; height: 15px; display: inline-block; margin-right: 8px; vertical-align: middle;
        border: 2px solid rgba(255,255,255,.45); border-top-color: #fff; border-radius: 50%;
        animation: rmSpin .7s linear infinite;
    }
    @keyframes rmSpin { to { transform: rotate(360deg); } }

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
        #billerName { float: none !important; width: 100% !important; padding-right: 0 !important; text-align: left !important; }
        #billerName h3 { padding-top: 0 !important; font-size: 22px; }
    }
    @media (max-width: 767px) {
        #tabs { padding: 20px 16px 0 !important; border-radius: 16px !important; }
        .rm-method { flex-basis: 100%; }
        .va-acct .num { font-size: 24px; letter-spacing: 2px; }
        .va-row b { max-width: 78%; }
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
            <div class="col-md-8 col-md-offset-2">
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
                                <div id="detailsStep">
                                <div class="form-group col-md-12" id="hideWhoDoYouWantToPay">
                                    <label for="whoDoYouWantToPay">Who do you want to pay <span class="red-text"> * </span></label>
                                    <div class="rm-autocomplete">
                                        <input type="text" class="form-control" name="whoDoYouWantToPay" id="whoDoYouWantToPay" value="" placeholder="Who do you want to pay" required autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="billerList" oninput="onBillerInput()" onkeydown="onBillerKeyDown(event)" onfocus="onBillerFocus()" onblur="onBillerBlur()">
                                        <div id="billerDropdown" class="rm-autocomplete-container">
                                            <ul id="billerList" role="listbox"></ul>
                                        </div>
                                    </div>
                                    <input type="hidden" name="whoDoYouWantToPayId" id="whoDoYouWantToPayId" value="">
                                </div>

                                <div class="form-group col-md-12" id="hidenameOfServiceOrPurpose">
                                    <label for="purpose">Name of service/purpose <span class="red-text"> * </span></label>
                                    <select class="form-control" name="nameOfServiceOrPurpose" id="purpose" data-errlabel="Name of service/purpose" required disabled>
                                        <option value="">Select who you want to pay first</option>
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

                                <div class="form-group col-md-12" id="turnstileGroup" style="padding-top: 8px; padding-bottom: 10px;">
                                    <div id="turnstileWidget" class="cf-turnstile rm-turnstile{{ $turnstileTestMode ? ' rm-turnstile-test' : '' }}" data-sitekey="{{ $turnstileSiteKey }}" data-theme="light" data-callback="onTurnstileSuccess" data-expired-callback="onTurnstileExpired" data-error-callback="onTurnstileError" data-timeout-callback="onTurnstileExpired"></div>
                                    <span id="turnstileError" class="rm-captcha-error" style="display: none;"></span>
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
                                        <button type="button" id="submit" class="button green large fill-horizontal effect" onclick="continueToPayment()" style="flex: 1; text-align: center; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 20px; background-color: #f36b38; border-color: #f36b38; text-transform: none; margin: 0; padding: 0 16px;"><span style="color: #fff !important;">Submit</span></button>
                                    </div>
                                </div>
                                </div>

                                <div id="paymentStep" style="display: none;">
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
                                            <div><b>Secure card checkout via Paystack</b><br>Click Pay with Paystack to open the secure payment window. Your card details never touch our server.</div>
                                        </div>
                                        <div class="va-actions" style="margin-bottom: 15px;">
                                            <button type="button" id="cardPayButton" class="btn-confirm" onclick="payWithPaystack()"><i class="fa fa-credit-card" aria-hidden="true"></i>Pay with Paystack</button>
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
                                        <div style="display: flex; justify-content: flex-start; width: 100%;">
                                            <button type="button" id="backToDetails" class="button large effect fill-horizontal" onclick="goBackToDetails()" style="border-color: #f36b38 !important; flex: 0 1 220px; text-align: center; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 20px; text-transform: none; margin: 0; padding: 0 16px;"><span style="color: #f36b38 !important;">Back</span></button>
                                        </div>
                                        <div class="rm-processing hidden" id="processingInvoice">Processing... <img src="{{ asset('assets/remita/img/loading.gif') }}" alt=""></div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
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
    <span id="rrrNum">3100-4578-9021</span>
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
    var turnstileToken = "";
    var submitTimer = null;
    var isSubmitLoading = false;

    var BILLERS = @json($billers);
    var SERVICES_URL_TEMPLATE = @json(route('payment.biller-services', ['billerId' => '__BILLER_ID__']));
    var activeBillerId = "";
    var servicesRequestSeq = 0;
    var BILLER_RESULT_LIMIT = 30;
    var billerMatches = [];
    var activeBillerIndex = -1;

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

    function showTurnstileError(message) {
        var error = document.getElementById("turnstileError");
        if (!error) {
            return;
        }
        error.textContent = message;
        error.style.display = "block";
    }

    function hideTurnstileError() {
        var error = document.getElementById("turnstileError");
        if (!error) {
            return;
        }
        error.textContent = "";
        error.style.display = "none";
    }

    function onTurnstileSuccess(token) {
        turnstileToken = token || "";
        hideTurnstileError();
    }

    function onTurnstileExpired() {
        turnstileToken = "";
        showTurnstileError("Verification expired. Please verify you are human again.");
    }

    function onTurnstileError() {
        turnstileToken = "";
        showTurnstileError("Security check could not load. Please disable any ad blocker and try again.");
    }

    function getTurnstileToken() {
        if (typeof turnstile !== "undefined") {
            try {
                var response = turnstile.getResponse();
                if (response) {
                    return response;
                }
            } catch (e) {}
        }
        return turnstileToken;
    }

    function resetTurnstile() {
        turnstileToken = "";
        hideTurnstileError();
        if (typeof turnstile !== "undefined") {
            try {
                turnstile.reset();
            } catch (e) {}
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

    function normalizeLabel(value) {
        return String(value || "").trim().toUpperCase();
    }

    function findBillerByLabel(label) {
        var normalized = normalizeLabel(label);
        if (!normalized) {
            return null;
        }
        for (var i = 0; i < BILLERS.length; i++) {
            if (normalizeLabel(BILLERS[i].label) === normalized) {
                return BILLERS[i];
            }
        }
        return null;
    }

    function filterBillers(phrase) {
        var query = String(phrase || "").trim().toLowerCase();
        if (!query) {
            return [];
        }
        var matches = [];
        for (var i = 0; i < BILLERS.length; i++) {
            if (String(BILLERS[i].label || "").toLowerCase().indexOf(query) !== -1) {
                matches.push(BILLERS[i]);
                if (matches.length >= BILLER_RESULT_LIMIT) {
                    break;
                }
            }
        }
        return matches;
    }

    function highlightBillerLabel(label, phrase) {
        var text = String(label || "");
        var query = String(phrase || "").trim();
        if (!query) {
            return escapeHtml(text);
        }
        var lowerText = text.toLowerCase();
        var lowerQuery = query.toLowerCase();
        var html = "";
        var start = 0;
        var index;
        while ((index = lowerText.indexOf(lowerQuery, start)) !== -1) {
            html += escapeHtml(text.slice(start, index)) + "<b>" + escapeHtml(text.slice(index, index + query.length)) + "</b>";
            start = index + query.length;
        }
        return html + escapeHtml(text.slice(start));
    }

    function isBillerDropdownOpen() {
        var dropdown = document.getElementById("billerDropdown");
        return !!(dropdown && dropdown.classList.contains("open"));
    }

    function updateActiveBillerOption() {
        var list = document.getElementById("billerList");
        var input = document.getElementById("whoDoYouWantToPay");
        if (!list) {
            return;
        }
        var items = list.children;
        for (var i = 0; i < items.length; i++) {
            var isActive = i === activeBillerIndex;
            items[i].classList.toggle("selected", isActive);
            items[i].setAttribute("aria-selected", isActive ? "true" : "false");
        }
        if (!input) {
            return;
        }
        if (activeBillerIndex >= 0 && items[activeBillerIndex]) {
            input.setAttribute("aria-activedescendant", items[activeBillerIndex].id);
            if (items[activeBillerIndex].scrollIntoView) {
                items[activeBillerIndex].scrollIntoView({ block: "nearest" });
            }
        } else {
            input.removeAttribute("aria-activedescendant");
        }
    }

    function openBillerDropdown() {
        var dropdown = document.getElementById("billerDropdown");
        var input = document.getElementById("whoDoYouWantToPay");
        if (dropdown) {
            dropdown.classList.add("open");
        }
        if (input) {
            input.setAttribute("aria-expanded", "true");
        }
        updateActiveBillerOption();
    }

    function closeBillerDropdown() {
        activeBillerIndex = -1;
        var dropdown = document.getElementById("billerDropdown");
        var input = document.getElementById("whoDoYouWantToPay");
        if (dropdown) {
            dropdown.classList.remove("open");
        }
        if (input) {
            input.setAttribute("aria-expanded", "false");
        }
        updateActiveBillerOption();
    }

    function renderBillerDropdown() {
        var input = document.getElementById("whoDoYouWantToPay");
        var list = document.getElementById("billerList");
        var phrase = input ? String(input.value || "").trim() : "";
        billerMatches = filterBillers(phrase);
        activeBillerIndex = -1;
        if (list) {
            list.innerHTML = "";
            for (var i = 0; i < billerMatches.length; i++) {
                var biller = billerMatches[i];
                var li = document.createElement("li");
                li.id = "billerOption" + i;
                li.setAttribute("role", "option");
                li.setAttribute("aria-selected", "false");
                li.innerHTML = '<div class="eac-item">' + highlightBillerLabel(biller.label, phrase) + "</div>";
                (function (index) {
                    li.addEventListener("mouseover", function () {
                        activeBillerIndex = index;
                        updateActiveBillerOption();
                    });
                    li.addEventListener("mousedown", function (event) {
                        event.preventDefault();
                    });
                    li.addEventListener("click", function (event) {
                        event.preventDefault();
                        selectBillerByIndex(index);
                    });
                })(i);
                list.appendChild(li);
            }
        }
        if (!billerMatches.length) {
            closeBillerDropdown();
            return;
        }
        openBillerDropdown();
    }

    function selectBillerByIndex(index) {
        if (index < 0 || index >= billerMatches.length) {
            return;
        }
        chooseBiller(billerMatches[index]);
    }

    function chooseBiller(biller) {
        if (!biller) {
            return;
        }
        var input = document.getElementById("whoDoYouWantToPay");
        var hidden = document.getElementById("whoDoYouWantToPayId");
        if (input) {
            input.value = biller.label;
        }
        if (hidden) {
            hidden.value = String(biller.id);
        }
        closeBillerDropdown();
        billerMatches = [];
        activeBillerIndex = -1;
        hideFormError();
        if (String(biller.id) === String(activeBillerId)) {
            return;
        }
        activeBillerId = String(biller.id);
        loadBillerServices(activeBillerId);
    }

    function selectedPurposeText() {
        var sel = document.getElementById("purpose");
        if (!sel || sel.selectedIndex < 0) {
            return "";
        }
        var opt = sel.options[sel.selectedIndex];
        return opt ? String(opt.textContent || opt.text || "").trim() : "";
    }

    function setPurposeMessage(message) {
        var sel = document.getElementById("purpose");
        if (!sel) {
            return;
        }
        sel.innerHTML = "";
        var option = document.createElement("option");
        option.value = "";
        option.textContent = message || "Select who you want to pay first";
        sel.appendChild(option);
        sel.disabled = true;
    }

    function populatePurposeOptions(services, selectedId) {
        var sel = document.getElementById("purpose");
        if (!sel) {
            return;
        }
        sel.innerHTML = "";
        var placeholder = document.createElement("option");
        placeholder.value = "";
        placeholder.textContent = "Name of Service/Purpose";
        sel.appendChild(placeholder);
        var hasSelected = false;
        (services || []).forEach(function (service) {
            var opt = document.createElement("option");
            opt.value = String(service.id);
            opt.textContent = service.name;
            if (String(service.id) === String(selectedId || "")) {
                hasSelected = true;
            }
            sel.appendChild(opt);
        });
        sel.value = hasSelected ? String(selectedId) : "";
        sel.disabled = !(services && services.length);
        if (!services || !services.length) {
            placeholder.textContent = "No services available for this biller";
        }
    }

    function setServicesLoading() {
        setPurposeMessage("Loading services...");
    }

    function resetBillerSelection(message) {
        activeBillerId = "";
        servicesRequestSeq++;
        var hidden = document.getElementById("whoDoYouWantToPayId");
        if (hidden) {
            hidden.value = "";
        }
        billerMatches = [];
        activeBillerIndex = -1;
        closeBillerDropdown();
        setPurposeMessage(message);
    }

    function loadBillerServices(billerId) {
        var requestSeq = ++servicesRequestSeq;
        setServicesLoading();
        fetch(SERVICES_URL_TEMPLATE.replace("__BILLER_ID__", encodeURIComponent(billerId)))
            .then(function (response) {
                if (!response.ok) {
                    throw new Error("Request failed");
                }
                return response.json();
            })
            .then(function (data) {
                if (requestSeq !== servicesRequestSeq) {
                    return;
                }
                var services = Array.isArray(data.services) ? data.services : [];
                populatePurposeOptions(services, "");
            })
            .catch(function () {
                if (requestSeq !== servicesRequestSeq) {
                    return;
                }
                activeBillerId = "";
                populatePurposeOptions([], "");
                toast("Could not load services for that biller. Please try again.", true);
            });
    }

    function onBillerInput() {
        var input = document.getElementById("whoDoYouWantToPay");
        var hidden = document.getElementById("whoDoYouWantToPayId");
        var text = input ? String(input.value || "").trim() : "";
        if (text === "") {
            resetBillerSelection("Select who you want to pay first");
            return;
        }
        var exact = findBillerByLabel(text);
        if (!exact || !hidden || hidden.value !== String(exact.id)) {
            resetBillerSelection("Select a valid biller from the list");
        }
        renderBillerDropdown();
    }

    function onBillerFocus() {
        var input = document.getElementById("whoDoYouWantToPay");
        if (!input) {
            return;
        }
        if (String(input.value || "").trim() !== "") {
            renderBillerDropdown();
        }
    }

    function onBillerBlur() {
        setTimeout(function () {
            var active = document.activeElement;
            if (active && active.closest && active.closest("#billerDropdown")) {
                return;
            }
            closeBillerDropdown();
            var input = document.getElementById("whoDoYouWantToPay");
            var hidden = document.getElementById("whoDoYouWantToPayId");
            var text = input ? String(input.value || "").trim() : "";
            if (text === "") {
                if (String(activeBillerId) !== "") {
                    resetBillerSelection("Select who you want to pay first");
                }
                return;
            }
            var exact = findBillerByLabel(text);
            if (exact) {
                if (!hidden || hidden.value !== String(exact.id)) {
                    chooseBiller(exact);
                } else if (input) {
                    input.value = exact.label;
                }
                return;
            }
            if (String(activeBillerId) !== "") {
                resetBillerSelection("Select a valid biller from the list");
            }
        }, 200);
    }

    function onBillerKeyDown(event) {
        var key = event.key || "";
        if (key === "ArrowDown" || key === "ArrowUp") {
            if (!isBillerDropdownOpen()) {
                renderBillerDropdown();
            }
            if (!billerMatches.length) {
                return;
            }
            event.preventDefault();
            if (key === "ArrowDown") {
                activeBillerIndex = activeBillerIndex < billerMatches.length - 1 ? activeBillerIndex + 1 : 0;
            } else {
                activeBillerIndex = activeBillerIndex > 0 ? activeBillerIndex - 1 : billerMatches.length - 1;
            }
            updateActiveBillerOption();
            return;
        }
        if (key === "Enter") {
            var input = document.getElementById("whoDoYouWantToPay");
            var exact = findBillerByLabel(input ? input.value : "");
            var dropdownOpen = isBillerDropdownOpen();
            if (dropdownOpen || exact) {
                event.preventDefault();
            }
            if (dropdownOpen && billerMatches.length && activeBillerIndex >= 0) {
                selectBillerByIndex(activeBillerIndex);
            } else if (exact) {
                chooseBiller(exact);
            } else if (dropdownOpen && billerMatches.length === 1) {
                selectBillerByIndex(0);
            }
            return;
        }
        if (key === "Escape" && isBillerDropdownOpen()) {
            event.preventDefault();
            closeBillerDropdown();
        }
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

        if (isTransfer) {
            renderFixedAccount();
        }

        if (!silent && changed) {
            toast(isTransfer
                ? "Bank transfer selected — send to 9652097089 (Titan Bank)"
                : "Card selected — use Pay with Paystack below to complete payment");
        }
    }

    function onCurrencyChange() {
        var sel = document.getElementById("selectCurrency");
        if (sel && sel.value !== "₦") {
            sel.value = "₦";
            toast("Only NGN (Nigerian Naira) is supported for this payment.", true);
        }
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

        var billerInput = document.getElementById("whoDoYouWantToPay");
        var billerHidden = document.getElementById("whoDoYouWantToPayId");
        var biller = findBillerByLabel(billerInput ? billerInput.value : "");

        if (!biller || !billerHidden || billerHidden.value !== String(biller.id)) {
            return fail("Please select who you want to pay from the list");
        }
        var purposeEl = document.getElementById("purpose");
        if (!purposeEl || !purposeEl.value) {
            return fail("Please select name of service/purpose");
        }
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

    function scrollToFormTop() {
        var tabs = document.getElementById("tabs");
        if (tabs && tabs.scrollIntoView) {
            tabs.scrollIntoView({ behavior: "smooth", block: "start" });
        }
    }

    function setSubmitLoading(isLoading) {
        var btn = document.getElementById("submit");
        if (!btn) {
            return;
        }
        if (isLoading) {
            if (!btn.dataset.defaultHtml) {
                btn.dataset.defaultHtml = btn.innerHTML;
            }
            btn.classList.add("is-processing");
            btn.disabled = true;
            btn.setAttribute("aria-busy", "true");
            btn.innerHTML = '<span class="rm-spinner" aria-hidden="true"></span><span style="color: #fff !important;">Please wait...</span>';
        } else {
            btn.classList.remove("is-processing");
            btn.disabled = false;
            btn.removeAttribute("aria-busy");
            if (btn.dataset.defaultHtml) {
                btn.innerHTML = btn.dataset.defaultHtml;
            }
        }
    }

    function cancelSubmitLoading() {
        if (submitTimer !== null) {
            clearTimeout(submitTimer);
            submitTimer = null;
        }
        isSubmitLoading = false;
        setSubmitLoading(false);
    }

    function openPaymentStep() {
        var details = document.getElementById("detailsStep");
        var payment = document.getElementById("paymentStep");
        if (details) { details.style.display = "none"; }
        if (payment) { payment.style.display = "block"; }
        switchMethod(selectedMethod, true);
        scrollToFormTop();
    }

    function continueToPayment() {
        if (isSubmitLoading) {
            return;
        }
        if (!validate()) {
            return;
        }
        if (!getTurnstileToken()) {
            var message = "Please verify you are human";
            showTurnstileError(message);
            showFormError(message);
            toast(message, true);
            return;
        }
        hideTurnstileError();
        isSubmitLoading = true;
        setSubmitLoading(true);
        submitTimer = setTimeout(function () {
            submitTimer = null;
            isSubmitLoading = false;
            setSubmitLoading(false);
            openPaymentStep();
        }, 3000);
    }

    function goBackToDetails() {
        var details = document.getElementById("detailsStep");
        var payment = document.getElementById("paymentStep");
        if (payment) { payment.style.display = "none"; }
        if (details) { details.style.display = "block"; }
        hideFormError();
        scrollToFormTop();
    }

    function confirmTransfer() {
        if (!validate()) {
            return;
        }
        var name = document.getElementById("fullName").value.trim();
        var email = document.getElementById("email").value.trim();
        var phone = document.getElementById("phone").value.trim();
        var purpose = selectedPurposeText();
        var rrr = document.getElementById("rrrNum").textContent.trim();
        var amount = getAmount() + paystackFee(getAmount());
        var ref = "TRF-" + Date.now() + "-" + Math.floor(Math.random() * 100000);
        onPaymentSuccess({ reference: ref, channel: "transfer" }, {
            name: name,
            email: email,
            phone: phone,
            purpose: purpose,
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
        var purpose = selectedPurposeText();
        var rrr = document.getElementById("rrrNum").textContent.trim();
        var amount = getAmount();
        var kobo = Math.round(amount * 100);
        var ref = "RMTA-" + Date.now() + "-" + Math.floor(Math.random() * 100000);
        var payBtn = document.getElementById("cardPayButton");

        if (payBtn) {
            payBtn.classList.add("is-processing");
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
                    { display_name: "Channel", variable_name: "channel", value: "card" }
                ]
            },
            channels: ["card"],
            label: "Remita RRR " + rrr,
            onClose: function () {
                if (payBtn) {
                    payBtn.classList.remove("is-processing");
                }
                toast("Payment popup closed — no charge made.", true);
            },
            callback: function (response) {
                if (payBtn) {
                    payBtn.classList.remove("is-processing");
                }
                onPaymentSuccess(response, {
                    name: name,
                    email: email,
                    phone: phone,
                    purpose: purpose,
                    rrr: rrr,
                    amount: amount,
                    ref: response.reference || ref
                });
            }
        });

        handler.openIframe();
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

        toast("Payment successful! Ref: " + data.ref);
        generateRRR(true);
        resetTurnstile();
    }

    function closeModal() {
        document.getElementById("successModal").classList.remove("show");
    }

    function resetForm() {
        cancelSubmitLoading();
        var billerInput = document.getElementById("whoDoYouWantToPay");
        if (billerInput) {
            billerInput.value = "";
        }
        resetBillerSelection("Select who you want to pay first");
        document.getElementById("fullName").value = "";
        document.getElementById("phone").value = "";
        document.getElementById("email").value = "";
        document.getElementById("selectCurrency").value = "₦";
        selectedMethod = "";
        goBackToDetails();
        resetTurnstile();
        hideFormError();
        toast("Form reset");
    }

    (function () {
        var el = document.getElementById("js-copy-right");
        if (el) {
            el.textContent = new Date().getFullYear();
        }
    })();

    renderFixedAccount();
    switchMethod("transfer", true);
</script>
</body>
</html>
