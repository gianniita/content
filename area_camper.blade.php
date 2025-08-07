<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="La OSIMO SERVIZI S.P.A. è una società CONTROLLATA al 100% dal Comune di Osimo, nata a giugno 2016 dalla FUSIONE per INCORPORAZIONE della IM.">
    <meta name="keywords" content="Osimo, Servizi">

    <title>Servizi - Mobilità - Parcheggi/Impianto di risalità - Area attrezzata camper "PLEIN AIR" - Osimo Servizi
    </title>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @extends('layouts.home')

    @section('content')
        <!-- INTRO LINE BLOCK -->
        <section id="content-left" class="bg-color3">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <img class="screen" src="{{ asset('images/area-camper.jpg') }}" alt="Area Camper">
                    </div>
                </div>
            </div>
        </section>

        <!-- MAP HALF LEFT BLOCK -->
        <section id="map-half-left" class="cover-bg">
            <div class="container">
                <div class="row">

                    <!-- menu -->
                    @include('Menus.menu_mobilita')

                    <div class="col-md-9">
                        <h2 data-selector="Footer" id="area_camper">Area attrezzata camper "PLEIN AIR"</h2>
                        <hr class="style-two">
                        <div class="form-container">
                            @if (session('sent'))
                                <div class="alert alert-success alert-block">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ session('sent') }}</strong>
                                </div>
                            @endif
                            @if (session('err'))
                                <div class="alert alert-danger alert-block">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ session('err') }}</strong>
                                </div>
                            @endif


                            <!--
							<h3 class="title"><strong>AVVISO ALL'UTENZA</strong></h3>
                            <h2 Style="text-align:justify; font-size: 30px; font-weight: 300; line-height:1.5;">
                                Si comunica a tutti gi utenti dell'area camper "plen air" che a partire dal 5 maggio 2025 il parcheggio resterà chiuso per lavori di manutenzione ordinaria.<br>
								Si prega pertanto di rimuovere tutti i veicoli entro tale data, al fine di evitare la rimozione forzata. 
                            </h2>
							-->	

                             
							<h3 class="title"><strong>Registrazione AREA CAMPER</strong></h3>
                            <h4 class="title" Style="text-align:justify;">
                                L'accesso è consentito soltanto previa registrazione da effettuare mediante la compilazione
                                dei campi sottostanti, alla fine della quale, dopo aver cliccato il tasto "INVIA" si
                                riceverà per sms il codice numerico da inserire sul tastierino presente all'ingresso:
                            </h4>

                            <form action="{{ url('area_camper') }}"role="form" id="contact_form" method="POST"
                                novalidate="novalidate">

                                @csrf

                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Nome" name="name" value="{{ old('name') }}">
                                    @error('name')
                                        <span class="invalid-feedback text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Cognome" name="surname" value="{{ old('surname') }}">
                                    @error('surname')
                                        <span class="invalid-feedback text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Targa camper" name="camper_plate" value="{{ old('camper_plate') }}">
                                    @error('camper_plate')
                                        <span class="invalid-feedback text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group" id="fiscalcode-container">
                                    <input type="text" class="form-control" placeholder="Codice Fiscale" name="fiscalcode" value="{{ old('fiscalcode') }}">
                                    @error('fiscalcode')
                                        <span class="invalid-feedback text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control" placeholder="Email" name="email" value="{{ old('email') }}">
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control" placeholder="Email PEC" name="emailPEC" value="{{ old('emailPEC') }}">
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Indirizzo di residenza" name="address" value="{{ old('address') }}">
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Città di residenza" name="city" value="{{ old('city') }}">
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Provincia di residenza" name="provincia" value="{{ old('provincia') }}">
                                </div>
                                <div class="form-group" Style="text-align:left; margin-bottom: 40px;">
                                    Numero telefono cellulare comprensivo di prefisso telefonico internazionale
                                    <input type="tel" class="form-control" placeholder="Es: 1234567890" name="telephone"
                                        id="telephone" value="{{ old('telephone') }}">
                                    <input type="hidden" id="phone" name="phone" value="{{ old('phone', '+39') }}">
                                    @error('phone')
                                        <span class="invalid-feedback text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

							   <div class="panel"> <a class="panel-heading collapsed" data-toggle="collapse" href="#sansioni"> <span class="editContent"><strong>Clicca per aprire</strong> - Sanzioni previste dalla Legge Regionale n. 9 del 11-07-2006 T.U. Turismo (art. 35, comma 4 e art. 45, comma 11)</span></a>
								   <div id="sansioni" class="panel-collapse collapse">
									   <div class="panel-body">
											<p class="desc-text editContent">LEGGE REGIONALE n. 9 del 11/07/2006 – Testo unico delle norme regionali in materia di turismo.<br>
											<strong>Art. 35 Realizzazione e gestione</strong><br>
											La sosta nelle aree il periodo massimo di sosta è elevato a settantadue ore.<br>
											<strong>Art. 45 Sanzioni amministrative</strong><br>
											11. L'inosservanza dei termini di cui all'articolo 35, comma 4, comporta l'irrogazione della sanzione amministrativa da euro 150,00 a euro 300,00.</p>
									   </div>
								   </div>
							   </div>

								<div style="display: flex; align-items: center; margin-bottom: 40px;">
                                    @error('acceptCheckbox')
                                        <span class="invalid-feedback text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
									<input name="acceptCheckbox" type="checkbox" id="acceptCheckbox" disabled style="width: 25px; height: 25px; margin-right: 10px;" onchange="$(this).val() == 1 ? $(this).val(0)  : $(this).val(1);" value="{{ old('acceptCheckbox', '0') }}" {{ old('acceptCheckbox') == '1' ? 'checked' : '' }}>
									<label for="acceptCheckbox">Dichiaro di aver preso visione delle sanzioni previste dalla Legge Regionale n. 9 del 11-07-2006 T.U. Turismo (art. 35, comma 4 e art. 45, comma 11).</label>
								</div>

							   <div class="panel"> <a class="panel-heading collapsed" data-toggle="collapse" href="#regolamento"> <span class="editContent"><strong>Clicca per aprire</strong> - REGOLAMENTO PER LA SOSTA IN AREA ATTREZZATA "PLEIN AIR"</span></a>
								   <div id="regolamento" class="panel-collapse collapse">
									   <div class="panel-body">
											<p class="desc-text editContent">L'area attrezzata per la sosta di camper/autocaravan
												"PLEIN AIR" è sita in Via Alcide de Gasperi 73 e ha la possibilità di ospitare
												massimo n. 8 camper; è ubicata al di sotto del maxi-parcheggio e dell'impianto di
												risalita, in una zona dedicata e indipendente dalla quale è possibile spostarsi a
												piedi per raggiungere tutto ciò di cui si può aver bisogno e visitare il centro
												storico della città. La sosta all'interno dell'area è consentita solo a camper che
												devono quindi poggiare sul suolo solo con le ruote, non emettere deflussi propri e
												non occupare la sede stradale in misura eccedente il proprio ingombro. I veicoli
												dovranno essere parcheggiati all'interno degli spazi delimitati.</p>

											<p class="desc-text editContent"><strong>La fruizione dell'area sosta è soggetta alle
													seguenti limitazioni</strong>:</p>
											<ul>

												<li><strong>&#8226;</strong> la sosta dei camper è permessa per un periodo di tempo
													non superiore a 72 ore dal momento dell'insediamento, il momentaneo
													allontanamento non garantisce la permanenza del posto;</li><br>

												<li><strong>&#8226;</strong> è vietato sostare nella zona centrale dell'area o
													comunque in modo da ostacolare il transito degli altri veicoli. E' altresì
													vietato sostare in prossimità dell'accesso dell'area, in modo tale da rendere
													difficoltosa la manovra di ingresso o di uscita. Il gestore dell'area sosta è
													autorizzato ad intervenire per lo spostamento e/o rimozione dei mezzi
													parcheggiati in modo irregolare o inadeguato;</li><br>

												<li><strong>&#8226;</strong> è assolutamente vietato all'interno dell'area
													l'asportazione ed il danneggiamento di materiali ed oggetti di proprietà
													comunale; il gioco con palloni od oggetti da lancio; il lavaggio e lo
													stendimento di panni fuori dalle vetture o dalle aree dedicate; il transito e/o
													la sosta di veicoli a motore diversi dai camper (ad eccezione dei motocicli in
													dotazione ai camperisti); la sosta dei mezzi con il motore acceso, anche durante
													le operazioni di carico e scarico; l'utilizzo di gruppi elettrogeni, anche se
													silenziati; l'apertura o l'installazione di verande; l'accensione di fuochi e
													l'utilizzo di fornelli da campeggio, piastre, o simili su superfici esterne; il
													dispiegamento di sedie e/o tavolini;</li><br>

												<li><strong>&#8226;</strong> gli animali devono essere custoditi in modo da evitare
													molestie, disturbi o danni alle cose e/o alle persone. E' fatto obbligo di
													tenere al guinzaglio i cani e di raccogliere i loro bisogni, nel rispetto della
													normativa regionale e comunale in materia;</li><br>

												<li><strong>&#8226;</strong> sono assolutamente vietate tutte le attività rumorose
													in contrasto con la quiete pubblica e privata, nel rispetto delle vigenti
													normative di riferimento, come, a titolo meramente esemplificativo e non
													esaustivo, tenere radio, televisori o diffusori accesi ad alto volume o comunque
													ad un volume che possa disturbare il vicino più immediato, o effettuare
													schiamazzi diurni o notturni;</li><br>

											</ul>

											<p class="desc-text editContent">L'area sosta non è custodita, ma è presente un sistema
												di videosorveglianza atto a garantire una maggiore sicurezza da e verso l'esterno.
												Il gestore resta comunque esonerato da ogni responsabilità in ordine a danni alle
												cose e/o alle persone che si verificassero all'interno.</p>
									   </div>
								   </div>
							   </div>

								<div style="display: flex; align-items: center; margin-bottom: 40px;">
                                    @error('acceptCheckbox2')
                                        <span class="invalid-feedback text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
									<input name="acceptCheckbox2" type="checkbox" id="acceptCheckbox2" disabled style="width: 25px; height: 25px; margin-right: 10px;" onchange="$(this).val() == 1 ? $(this).val(0)  : $(this).val(1);" value="{{ old('acceptCheckbox2', '0') }}" {{ old('acceptCheckbox2') == '1' ? 'checked' : '' }}>
									<label for="acceptCheckbox2">Dichiaro di aver preso visione ed accettare il REGOLAMENTO PER LA SOSTA IN AREA ATTREZZATA "PLEIN AIR".</label>
								</div>

                                <div class="form-group">
                                    {!! NoCaptcha::renderJs() !!}
                                    {!! NoCaptcha::display() !!}
                                    <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                </div>
                                <button type="submit" id="contact_submit" data-loading-text="•••" class="btn btn-lg btn-block btn-primary" style="margin-top: 10px;">Invia</button>
                            </form>
                        </div>

                    </div>
                    <div class="col-md-12" Style="margin-top:30px;">
                        <div class="col-md-12">
                            <div class="embed-responsive embed-responsive-4by3" Style="margin-bottom:100px;">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2894.942239592518!2d13.482795815230729!3d43.48267577912743!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x132d87199b96260d%3A0xf8f21c6078b43e1f!2sArea%20Camper!5e0!3m2!1sit!2sit!4v1624542139405!5m2!1sit!2sit"
                                    style="border:0; height:100%;" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Load CSS and JS for intlTelInput -->
        <link rel="stylesheet" href="https://cdn.tutorialjinni.com/intl-tel-input/17.0.8/css/intlTelInput.css" />
        <script src="https://cdn.tutorialjinni.com/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
        
        <script>
            $(document).ready(function() {
                // Initialize intlTelInput
                let input = document.querySelector("#telephone");
                let iti = null;

                function initializePhoneInput() {
                    // Destroy existing instance if it exists
                    if (iti) {
                        iti.destroy();
                    }

                    // Initialize intlTelInput
                    iti = window.intlTelInput(input, {
                        separateDialCode: true,
                        autoHideDialCode: true,
                        preferredCountries: ["it"],
                        utilsScript: "https://cdn.tutorialjinni.com/intl-tel-input/17.0.8/js/utils.js"
                    });

                    // Set initial country and phone value
                    @if(old('phone'))
                        let oldPhone = "{{ old('phone') }}";
                        let oldTelephone = "{{ old('telephone') }}";
                        if (oldPhone.startsWith('+')) {
                            let countryCode = oldPhone.substring(0, 3); // Get +XX
                            let countryData = iti.getCountryData().find(country => '+' + country.dialCode === countryCode);
                            if (countryData) {
                                iti.setCountry(countryData.iso2);
                            }
                        }
                        if (oldTelephone) {
                            input.value = oldTelephone;
                        }
                    @endif

                    // Handle fiscal code visibility
                    updateFiscalCodeVisibility();
                }

                const updateFiscalCodeVisibility = () => {
                    let selectedCountryData = iti.getSelectedCountryData();
                    let countryCode = "+" + selectedCountryData.dialCode;
                    
                    if (countryCode === "+39") {
                        $('#fiscalcode-container').show();
                    } else {
                        $('#fiscalcode-container').hide();
                    }
                };

                const updatePhoneInput = () => {
                    let selectedCountryData = iti.getSelectedCountryData();
                    let countryCode = "+" + selectedCountryData.dialCode;
                    let phoneNumber = input.value.replace(/\D/g, ''); // Remove non-digits
                    
                    $('#phone').val(countryCode + phoneNumber);
                    updateFiscalCodeVisibility();
                };

                // Initialize the phone input
                initializePhoneInput();

                // Event listeners
                input.addEventListener("keyup", function() {
                    updatePhoneInput();
                });

                input.addEventListener("countrychange", function() {
                    updatePhoneInput();
                });

                // Handle checkbox panel functionality
                function toggleCheckbox(panelId, checkboxId) {
                    $(panelId).on('show.bs.collapse', function () {
                        $(checkboxId).prop('disabled', false);
                    });

                    $(panelId).on('hide.bs.collapse', function () {
                        if (!$(panelId).hasClass('in')) {
                            $(checkboxId).prop('disabled', true);
                        }
                    });

                    // Check if panel should be opened based on old values
                    @if(old('acceptCheckbox') == '1')
                        $(panelId).collapse('show');
                        $(checkboxId).prop('disabled', false);
                    @endif
                }

                function toggleCheckbox2(panelId, checkboxId) {
                    $(panelId).on('show.bs.collapse', function () {
                        $(checkboxId).prop('disabled', false);
                    });

                    $(panelId).on('hide.bs.collapse', function () {
                        if (!$(panelId).hasClass('in')) {
                            $(checkboxId).prop('disabled', true);
                        }
                    });

                    // Check if panel should be opened based on old values
                    @if(old('acceptCheckbox2') == '1')
                        $(panelId).collapse('show');
                        $(checkboxId).prop('disabled', false);
                    @endif
                }

                // Apply checkbox functionality
                toggleCheckbox('#sansioni', '#acceptCheckbox');
                toggleCheckbox2('#regolamento', '#acceptCheckbox2');

                // Handle form reset after successful submission
                @if(session('sent'))
                    // Reset form if submission was successful
                    setTimeout(function() {
                        $('#contact_form')[0].reset();
                        $('#phone').val('+39');
                        
                        // Reset checkboxes
                        $('#acceptCheckbox').prop('checked', false).val('0').prop('disabled', true);
                        $('#acceptCheckbox2').prop('checked', false).val('0').prop('disabled', true);
                        
                        // Close panels
                        $('#sansioni').collapse('hide');
                        $('#regolamento').collapse('hide');
                        
                        // Reset phone input
                        iti.setCountry('it');
                        input.value = '';
                        updatePhoneInput();
                        
                        // Hide alert after 5 seconds
                        $('.alert-success').fadeOut(5000);
                    }, 100);
                @endif
            });
        </script>

    @endsection