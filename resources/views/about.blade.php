@extends('layout.app')

<link rel="stylesheet" href="{{ asset('css/variables.css') }}">

@section('title', __('messages.about'))
<style>
    .body
    {
        margin-left: var(--body-margin);
        margin-right: var(--body-margin);
    }
    .detail_image
    {
        margin-top: var(--detail-image-margin-top);
        margin-bottom: var(--detail-image-margin-bottom);
        width: var(--detail-image-width); 
    }
    .agency_title
    {
        font-size: var(--big-title-font-size);
        font-weight: var(--big-title-font-weight);  
        color:  var(--text-color);  
    }
    .hor_line
    {
        width: var(--big-line-width);
        height: var(--line-height);
        background-color: var(--text-color);
        margin-top: var(--big-line-margin);
        margin-bottom: var(--big-line-margin);
    }
    .about_agency,.structure,.crédit
    {
        font-size: var(--big-title-font-size);
        font-weight: var(--big-title-font-weight);
        column-count: 2;
        column-gap: 50px;
        margin-top: 50px;
    }
    .team{
        font-size: var(--font-size);
        font-weight: var(--big-title-font-weight);
        color: var(--text-color);
        max-width: var(--2-columns-paragraph-text-max-width);
        text-align: var(--paragraph-text-align);
    }
    .txt1
    {
        font-weight: var(--paragraph-font-weight);
        max-width: var(--2-columns-paragraph-text-max-width);
        font-size: var(--font-size);
        text-align: var(--paragraph-text-align);
        color: var(--text-color);
    }
    @media(max-width: 1150px){
        .about_agency,.structure,.crédit
        {
            column-count: 1;
            margin-top: 50px;
        }
        .txt1
        {
            font-weight: var(--paragraph-font-weight);
            max-width: var(--2-columns-paragraph-text-max-width);
            font-size: 20px;
            text-align: var(--paragraph-text-align);
            color: var(--text-color);
        }
        .agency_title
        {
            font-size: 50px;
            font-weight: var(--big-title-font-weight);  
            color:  var(--text-color);  
        }
    }
    @media (max-width:650px){
        .body{
            margin-left: 50px;
            margin-right: 50px;
        }   
        .agency_title
        {
            font-size: 50px;
            font-weight: var(--big-title-font-weight);  
            color:  var(--text-color);  
        }
    }
</style>
@section('content')
    <div class="body">
        <img class="detail_image" src="{{ asset('image/agency.png') }}" alt="about">
        <div class="hor_line"></div>
        <p class="agency_title">{{ __('messages.bureau')}}</p>
        <div class="about_agency">
            
            <p class="txt1">{{ __('messages.depuis_2023')}}</p>
            <!-- <p class="txt1">{{ __('messages.changement_climatique')}}</p> -->
            
            
        </div>
        <div class="structure">
            <div class="teams">
                <p class="team">{{ __('messages.vision')}} :</p>
                <p class="team">{{ __('messages.exercice_de_profession')}}</p>
                <!-- <p class="txt1">{{ __('messages.participation')}}</p> -->
            </div>
            
            <!-- <div class="distinction">
                <div class="distinction1">
                    <div class="team">{{ __('messages.distinction')}} :</div>
                    <div class="team">{{ __('messages.ajap_2020')}}</div>
                    <p class="txt1">{{ __('messages.lauréats')}}</p>
                </div>

                <div class="prix_dencouragement">
                    <p class="team">{{ __('messages.prix_dencouragement')}} :</p>
                    <p class="txt1">{{ __('messages.lauréat_du_prix')}}</p>
                </div>

                <div class="futur_architecture">
                    <p class="team">{{ __('messages.futur_architecture')}} :</p>
                    <p class="txt1">{{ __('messages.lauréat_du_concours')}}</p>
                </div>
                
                <div class="faire_2020">
                    <p class="team">{{ __('messages.faire_2020')}} :</p>
                    <p class="txt1">{{ __('messages.lauréat_de_projet')}}</p>
                </div>
            </div> -->
        </div>

        <!-- <div class="hor_line"></div>
        <div class="stage">
            <div class="team">{{ __('messages.stage')}} :</div>
            <p class="txt1">{{ __('messages.recherche_de_nouveaux_cv')}}</p>
        </div> -->

        <!-- <div class="hor_line"></div>

        <div class="crédit">
            <div class="info1">
                <div class="title">{{ __('messages.crédit')}}</div>

                <p class="txt1">{{ __('messages.renderings')}}</p>
                <div class="team">{{ __('messages.sora_images')}}</div>

                <p class="txt1">{{ __('messages.design_graphique')}}</p>
                <div class="team">{{ __('messages.travaux_pratiques')}}</div>
            </div>
            <div class="info2">

                <p class="txt1">{{ __('messages.photographie_stijn')}}</p>
                <div class="team">{{ __('messages.giaime_meloni')}}</div>

                <p class="txt1">{{ __('messages.typographie')}}</p>
                <div class="team">{{ __('messages.travaux_pratiques')}}</div>
            </div>
            
        </div> -->
    </div>
    

@endsection