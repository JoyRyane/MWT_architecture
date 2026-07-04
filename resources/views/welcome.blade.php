@extends('layout.app')

@section('title', __('messages.welcome'))

<style>
    .welcome_content{
        padding-left: 100px;
        padding-right: 100px;
    }
    .intro{
        font-size: 50px;
        font-weight: bold;
        text-align: justify;
        margin-top: var(--detail-image-margin-top);
    }
    .grid{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 20px;
    }
    .grid-item{
        break-inside: avoid;
        margin-bottom: 4rem;
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    .grid-item:hover{
        transform: scale(1.07);
    }
    .grid-item img{
        width: 100%;
        height: auto;
        display: block;
    }
    .row{
        display: flex;
        justify-content: space-between;
    }
    .column img{
        margin-top: 20px;
        vertical-align: middle;
        height: auto;
        padding: 20px;
    }
    .image_title{
        font-weight: var(--big-title-font-weight);
        font-size: var(--font-size);
    }
    @media (max-width:650px){
        .intro{
            font-size: 30px;
            font-weight: bold;
            text-align: justify;
            margin-top: var(--detail-image-margin-top);
        }
        .image_title{
            font-size: 10px;
        }
        .welcome_content{
        margin-left: 20px;
        margin-right: 20px;
        }  
        .grid{
            column-count: 1;
            column-gap: 50px;
            margin-top: 70px;
            margin-bottom: 50px;
        }
    }
    @media (max-width:410px){
        .intro{
            font-size: 30px;
            font-weight: bold;
            text-align: justify;
            margin-top: var(--detail-image-margin-top);
        }
        .image_title{
            font-size: 10px;
        }
        .grid{
            column-count: 1;
            column-gap: 50px;
            margin-top: 70px;
            margin-bottom: 50px;
        }
    }
</style>

@section('content')
    <div class="welcome_content">
        <p class="intro">{{ __('messages.intro')}}</p>
        <div class="footer_line"></div>
        <div class="grid"> 
            @foreach($images as $index => $image)
                <div class="grid-item">
                    <a href="{{ route('detail', $image['id']) }}">
                        <img src="{{ asset($image['src']) }}" alt="{{ __($image['alt']) }}">
                        <p class="image_title">{{ __($image['title']) }}</p>
                    </a>
                </div>  
            @endforeach
        </div>

        </div>
    </div>
    
    

@endsection



