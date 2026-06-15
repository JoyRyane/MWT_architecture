@extends('layout.app')

<link rel="stylesheet" href="{{ asset('css/variables.css') }}">

@section('title', __('messages.contact'))

<style>
    .body{
        margin-left: var(--body-margin);
        margin-right: var(--body-margin);
    }
    .detail_image{
        margin-top: var(--detail-image-margin-top);
        padding-bottom: 30px;
    }
    .agency{
        font-weight: var(--big-title-font-weight);
        font-size: var(--big-title-font-size);
        color: var(--text-color);
        margin-bottom: var(--detail-image-margin-bottom);
    }
    .icon_text{
        display: var(--content-display);
        margin-bottom: var(--detail-image-margin-bottom);
    }
    .icon{
        width: 30px;
        height: 30px;
        margin-right:10px;
    }
    .text{
        var(--font-size);
    }
    .hor_line
    {
        width: var(--big-line-width);
        height: var(--line-height);
        background-color: var(--text-color);
        margin-top: var(--big-line-margin);
        margin-bottom: var(--big-line-margin);
    }
    .form_wrapper{
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .short_info{
        display: flex;
        justify-content: space-between;
    }
    .textfield{
        width: 200%;
    }
    form{
        width:70%;
    }
    textarea{
        width: 100%;
    }
    .short_text{
        column-count: 2;
        column-gap: 1%;
    }
    .column1{
        width: 50%;
    }
    .column2{
        width: 50%;
    }
    input::placeholder,
    textarea::placeholder {
        color: #999;
        font-size: 14px;
        padding: 5px;
    }
    .terms{
        display: flex;
    }
    #checkbox_text{
        margin-left: 10px;
        margin-top: 20px;
        font-size: 20px;
    }
    .address{
        display: flex;
        justify-content: space-between;
    }
    @media (max-width:1550px){
        body{
            background-color: blue;
        }
        .detail_image{
            width: 90%;
        }
        .body{
            margin-left: 80px;
            margin-right: 80px;
        }
    }
    @media (max-width:540px){
        body{
            background-color: blue;
        }
        .address{
            display: block;
        }
        .detail_image{
            width: 100%;
        }
        .body{
            margin-left: 80px;
            margin-right: 80px;
        }
        .form_wrapper{
        display: flex;
        justify-item: center;
        align-items: center;
        }
        .short_info{
            display: block;
        }
        .textfield{
            width: 200%;
        }
        form{
            width:70%;
        }
        textarea{
            width: 100%;
        }
        .short_text{
            column-count: 1;
        }
        .column2{
            margin-top: 20px;
        }
    }
    
</style>


@section('content')
    <div class="body">
        <div class="address">
            <div class="addresse-paris">
                <div class="map">
                    <img class="detail_image" src="{{ asset('image/map_paris.png') }}" alt="paris">
                </div>
                <div class="info">
                    <center class="agency">{{ __('messages.agence_de_paris')}}</center>
                    <div class="detail">
                        <div class="more_info">
                            <div class="icon_text">
                                <img class="icon" src="{{ asset('image/location.png') }}" alt="paris">
                                <div class="text">15 avenue Charles de Gaulle, 78230 Le Pecq</div>
                            </div>
                            <div class="icon_text">
                                <img class="icon" src="{{ asset('image/phone.png') }}" alt="paris">
                                <div class="text">+33 6 59 36 59 94</div>
                            </div>
                            <div class="icon_text">
                                <img class="icon" src="{{ asset('image/email.png') }}" alt="paris">
                                <div class="text">contact@mwtarchitecture.com</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="addresse-douala">
                <div class="map">
                    <img class="detail_image" src="{{ asset('image/map_douala.png') }}" alt="douala">

                </div>
                <div class="info">
                    <center class="agency">{{ __('messages.agence_de_douala')}}</center>
                    <div class="detail">
                        <div class="more_info">
                            <div class="icon_text">
                                <img class="icon" src="{{ asset('image/location.png') }}" alt="paris">
                                <div class="text">n°87, Quartier les Hydrocarbures, Bonapriso, Douala.</div>
                            </div>
                            <div class="icon_text">
                                <img class="icon" src="{{ asset('image/phone.png') }}" alt="paris">
                                <div class="text">+237 6 88 31 66 93</div>
                            </div>
                            <div class="icon_text">
                                <img class="icon" src="{{ asset('image/email.png') }}" alt="paris">
                                <div class="text">contact@mwtarchitecture.com</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hor_line"></div>

        <div class="form_wrapper">
            <form action="#" method="POST">
                @csrf
                <div class="short_text">
                    <div class="column1">
                        <input type="text" class="textfield" name="surname" placeholder="{{ __('messages.prénom') }}*">

                        <br><br>

                        <input type="text" class="textfield" name="email" placeholder="{{ __('messages.email') }}*">

                        <br><br>

                        <input type="text" class="textfield" name="sujet" placeholder="{{ __('messages.sujet') }}*">
                        
                    </div>

                    <div class="column2">
                        <input type="text" class="textfield" name="name" placeholder="{{ __('messages.nom') }}*">

                        <br><br>

                    <input type="text" class="textfield" name="phone" placeholder="{{ __('messages.téléphone') }}*">

                    </div>
                    
                    
                </div>
                <br>
                

                <textarea id="message" name="message" rows="8" cols="40" placeholder="{{ __('messages.message')}}*"></textarea>

                <br><br>

                <div class="terms">
                    <input type="checkbox" name="agreement">
                    <p id="checkbox_text">{{ __('messages.terms_and_agreement') }}</p>
                </div>

                <p style="font-size:10px">{{ __('messages.en_cliquant') }}</p>

                <button type="submit">{{ __('messages.submit') }}</button>
            </form>
        </div>
        
    </div>
    

@endsection