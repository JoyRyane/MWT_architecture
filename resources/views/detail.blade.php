@extends('layout.app')

<link rel="stylesheet" href="{{ asset('css/variables.css') }}">

@section('title', __('messages.details'))
<style>
    .body{
        margin-left: var(--body-margin);
        margin-right: var(--body-margin);
    }
    .detail_image{
        margin-top: var(--detail-image-margin-top);
        margin-bottom: var(--detail-image-margin-bottom);
        width: var(--detail-image-width); 
    }
    .detail_title
    {
        font-size: var(--big-title-font-size);
        font-weight: var(--big-title-font-weight);  
        color:  var(--text-color);  
    }
    .text{
        font-weight: var(--paragraph-font-weight);
        font-size: var(--font-size);
        text-align: var(--paragraph-text-align);
        color: var(--text-color);
    }
    .grid{
        display: var(--content-display);
        justify-content: var(--end-justify-content);
        padding: var(--content-padding);
        margin-top: var(--program-margin-top);
    }
    .grid-text{
        display: var(--content-display);
        justify-content: var(--start-justify-content);
        padding: var(--content-padding);
        margin-top: var(--program-margin-top);
    }
    .grid2{
        display: var(--content-display);
        justify-content: var(--start-justify-content);
        padding: var(--content-padding);
        margin-top: var(--program-margin-top);
    }
    .detail-text{
        max-width: var(--detail-text-max-width);
        font-size: var(--detail-text-font-size);
        color: var(--text-color);
        text-align: var(--paragraph-text-align);
        font-weight: var(--1-block-font-weight);
    }
    .left-text{
        max-width: var(--left-text-max-width);
        font-size: var(--font-size);
        color: var(--text-color);
        text-align: var(--paragraph-text-align);
    }
    .hor_line{
        width: var(--small-line-width);
        height: var(--line-height);
        background-color: var(--text-color);
        margin-top: var(--small-line-margin-top);
    }
    .program{
        font-size: var(--font-size);
        color: var(--text-color);
        margin-top: var(--program-margin-top);
    }
    @media (max-width:1150px){
        .body{
        margin-left: 50px;
        margin-right: 50px;
        }
        .detail_image{
        margin-top: var(--detail-image-margin-top);
        margin-bottom: var(--detail-image-margin-bottom);
        width: var(--detail-image-width); 
        }
        .grid,.grid2{
            display: flex;
            justify-content: center;
            width: 50%;
            margin: auto;
        }
        .detail_title
        {
            font-size: 40px;
            font-weight: var(--big-title-font-weight);  
            color:  var(--text-color);  
        }
        .text{
        font-weight: var(--paragraph-font-weight);
        font-size: 20px;
        text-align: var(--paragraph-text-align);
        color: var(--text-color);
        }
        .left-text{
        font-weight: var(--paragraph-font-weight);
        font-size: 20px;
        text-align: var(--paragraph-text-align);
        color: var(--text-color);
        }
        .hor_line{
        width: var(--big-line-width);
        height: var(--line-height);
        background-color: var(--text-color);
        margin-top: var(--small-line-margin-top);
        }
    }
    @media (max-width:650px){
        .body{
        margin-left: 50px;
        margin-right: 50px;
        }   
    }
</style>
@section('content')
    <div class="body">
        
        <img class="detail_image" src="{{ asset($project['src']) }}" alt="{{ $project['alt'] }}"  >
        <!-- <p class="detail_title">{{ __('messages.identité_et_amènagement')}}</p>
        <p class="text">{{ __('messages.le_projet_daménagement')}}</p>
        <div class="grid">
            <img class="detail1" src="{{ asset('image/detail2.png') }}" alt="the logo" >
        </div>
        <div class="grid-text">
            <p class="left-text">{{ __('messages.le_projet_daménagement')}}</p>       
        </div>
        <div class="grid2">
            <img class="detail1" src="{{ asset('image/detail1.png') }}" alt="the logo" >
        </div> -->
            <div class="address">
                <!-- <div class="hor_line"></div> -->
                <div class="program">{{ __('messages.lieu')}}</h2>
                <p class="detail-text">{{ __($project['lieu']) }}</p> 

                <div class="hor_line"></div>
                <div class="program">{{ __('messages.client')}}</h2>
                <p class="detail-text">{{ __($project['client']) }}</p> 

                <div class="hor_line"></div>
                <div class="program">{{ __('messages.programme')}}</h2>
                <p class="detail-text">{{ __($project['programme']) }}</p> 

                <div class="hor_line"></div>
                <div class="program">{{ __('messages.superficie')}}</h2>
                <p class="detail-text">{{ __($project['superficie']) }}</p> 

                <div class="hor_line"></div>
                <div class="program">{{ __('messages.date_de_livraison')}}</h2>
                <p class="detail-text">{{ __($project['date_de_livraison']) }}</p> 

                <div class="hor_line"></div>
                <div class="program">{{ __('messages.team')}}</h2>
                <p class="detail-text">{{ __($project['team']) }}</p> 

                <div class="hor_line"></div>
                <div class="program">{{ __('messages.mission')}}</h2>
                <p class="detail-text">{{ __($project['mission']) }}</p> 

                <!-- <div class="hor_line"></div>
                <div class="program">{{ __('messages.statut')}}</h2>
                <p class="detail-text">{{ __($project['statut']) }}</p>  -->
            </div>
    </div>
    

@endsection