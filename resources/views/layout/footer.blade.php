<link rel="stylesheet" href="{{ asset('css/variables.css') }}">
<style>
    .footer_logo{
        
        width: var(--logo-length);
        height: var(--logo-length);
    }
    .text-div{
        width: var(--logo-length);
        height; var(--footer-height);
        padding: 15px;
    }
    .number,.agency{
        font-size: 20px;
    }
    footer{
        margin-left:120px;
        margin-right: 120px;
    }
    center{
        font-size: 12px;
        margin-bottom: 10px;
    }
    .social_links{
        margin-top: 10px;
    }
    .social_media{
        font-size: 20px;
    }
    .container{
        margin-top: 20px;
        margin-left: 16px;
        margin-right: 16px;
    }
    .scrollUp{
        width: 70px;
        float: right;
    }
    .footer_info{
        display: flex;
        justify-content: space-between;
        max-width: 100%;
    }
    .title{
        font-size: var(--font-size);
        font-weight: var(--big-title-font-weight);
    }
    .footer_line{
        background-color: var(--text-color);
        height: var(--line-height);
        width: var(--big-line-width:);
    }
    .scrollUp{
        position:fixed;
        bottom: 40px;
        right: 40px;
        z-index: 99;
        cursor: pointer;
        display: none;
        transition: opacity 0.3s ease;
        opacity: 1;
    }
    .text_div{
        display: flex;
        justify-content: space-between;
    }
    .city{
        margin-top: 18px;
    }
    @media (max-width:1150px){
        center{
            font-size: 8px;
        }
        .container{
        margin-top: 15px;
        }
        .number,.agency{
        font-size: 10px;
        }
        .title{
        font-size: 15px;
        }
        .social_media{
        font-size: 10px;
        }
        .footer_logo{
            width: 80px;
            height: 80px;
        }
        
        .scrollUp{
            width: 40px;
            height: 30px;
        }
        footer{
            margin-left:20px;
            margin-right: 20px;
        }
        .city{
            font-size: 10px;
            margin-top: 20px;
        }
        .social_links{
            margin-top: 4px;
        }
    }
    @media (max-width:620px){
        

        .footer_info{
            max-width: 100%;
        }
        footer{
            margin-left:20px;
            margin-right: 20px;
        }
        .social_links{
            margin-top: 4px;
        }
        .city{
            font-size: 10px;
            margin-top: 17px;
        }

    }
    
</style>
<footer>
    <div class="footer_line"></div>
    <div class="container">
        <div class="footer_info">
            <div>
                <img class="footer_logo"  src="{{ asset('image/logo.png') }}" alt="the logo">
                <div class="text_div">
                    <p class="city">Paris</p>
                    <p class="city">Douala</p>
                </div>
            </div>
            <div class="contact">
                <div class="number">
                    <div class="title">MWT Architecture</div>
                    <div  class="line"></div>
                    <p class="mt-3">+33 6 59 36 59 94</p>
                    <div>+237 6 88 31 66 93</div>
                </div>
                <p class = "social_links">
                    <a href="#" class="social_media">Instagram</a> 
                    <a href="#" class="social_media" style="margin-left: 50px;">Facebook</a>   
                </p>
            </div>
            <div class="agency">
                <div class="title">{{ __('messages.agency')}}</div>
                <div  class="line"></div>
                <p class="mt-3">{{ __('messages.paris_france')}}</p>
                <div>{{ __('messages.douala_cameroon')}}</div>
            </div>
        </div>
        <center>{{ date('Y') }} &copy; MWT Architecture.</center>
        <img class="scrollUp"  src="{{ asset('image/scrollUp.png') }}" alt="the logo" id="scrollUp" >
    </div>
</footer>
<script>
    const scrollUp = document.getElementById("scrollUp");
    window.addEventListener("scroll", () => {
        if(window.scrollY > 300){
            scrollUp.style.display = "block";
        }else{
            scrollUp.style.display = "none";
        }
    });
    scrollUp.addEventListener("click", () =>{
        window.scrollTo({
            top:0,
            behavior:"smooth"
        });
    });
</script>
