
<link rel="stylesheet" href="{{ asset('css/variables.css') }}">
<style>
    header{
        position: fixed;
        top: 0;
        width: 100%;
        background-color: #f9f9f9;
    }
    .header_content{
        display: flex;
        justify-content: space-between;
        margin-left: 16px;
        margin-right: 16px;
        margin-bottom: 16px;
    }
    .header_logo{
        width: 120px;
        height: 120px;
        margin-left: 70px;
        margin-top: 20px;
    }
    a{
        text-decoration:none; 
        color:black; 
        font-weight: 100;
        transition: 0.3s;
    }
    a.active{
        text-decoration: underline;
        font-weight: bold;
    }
    .line{
        background-color: #000000;
        height: 2px;
        width: 100%;
    }
    .nav-links{
        margin-right: 110px;
        margin-top: 20px;
    }
    .words{
        display: flex;
        justify-content: center;
        margin-top: 150px;
    }
    .item{
        margin-left: 20px;
        margin-right: 20px;
        font-weight: var(--paragraph-font-weight);
        font-size: var(--font-size);
        color: var(--text-color);
    }
    .hamburger{
        display: none;
    }
    .ham_form{
        display: none;
    }
    .lan_form{
        margin-top: 55px;
    }
    @media (max-width:1150px){
        nav{
        padding: 1rem;
        display: flex;
        }
        .hamburger{
            display: block;
        }
        .ham_form{
            display: block;
            margin-right: 80px;
            margin-top: -10px;
        }
        li{
            list-style: none;
        }
        .off-screen-menu{
            background-color: #F4E0CE;
            height: 100vh;
            width: 50%;
            max-width: 50%;
            position: fixed;
            top: 0;
            right: -700px;
            display: flex;
            flex-direction: column;
            font-size: var(--font-size);
            transition: .3s ease;
            margin-top: 20px;
        }
        ul{
            margin-top: 100px;
        }
        .off-screen-menu.active{
            right: 0;
        }
        .ham-menu{
            height: 50px;
            width: 50px;
            margin-left: auto;
            position: relative;
            align-item: left;
        }
        .ham-menu span{
            height: 2px;
            width: 100%;
            text-align: left;
            background-color: black;
            border-radius: 25px;
            position: absolute;
            top: 50%;
            left: -80%;
            transform: translate(-50%, -50%);
            transition: .3s ease;
        }
        .ham-menu span:nth-child(1){
            top: 25%;
        }
        .ham-menu span:nth-child(3){
            top: 75%;
        }
        .ham-menu.active span:nth-child(1){
            top: 50%;
            transform: translate(-50%, -50%) rotate(45deg);
        }
        .ham-menu.active span:nth-child(2){
            opacity: 0;
        }
        .ham-menu.active span:nth-child(3){
            top: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
        }
        .nav-links{
            display: none;
        }
        .words{
            display: flex;
            justify-content: center;
            margin-top: 110px;
        }
        .item{
            margin-left: 7px;
            margin-right: 7px;
            font-weight: var(--paragraph-font-weight);
            font-size: 20px;
            color: var(--text-color);
        }
        .header_logo{
            margin-top: 10px;
            width: 100px;
            height: 100px;
        }
        
    }
    @media (max-width:620px){
       .ham-menu span{
            height: 2px;
            width: 70%;
            background-color: black;
            border-radius: 25px;
            top: 50%;
            transform: translate(-50%, -50%);
            transition: .3s ease;
        }
        .header_logo{
            margin-top: 20px;
            width: 80px;
            height: 80px;
        }
        .nav-links{
            margin-right: 50px;
        }
        .ham_form{
            margin-top: -10px;
        }
    }
    
    @media (max-width:580px){
        .header_content{
            display: flex;
            justify-content: space-between;
            margin-left: -10px;
            margin-right: -10px;
            margin-bottom: 16px;
        }
       .item{
            margin-left: 7px;
            margin-right: 7px;
            font-weight: var(--paragraph-font-weight);
            font-size: 10px;
            color: var(--text-color);
        }
        .hamburger{
            display: block;
        }
        .ham_form{
            display: block;
            margin-right: 80px;
            width: -500px;
            margin-top: -10px;
        }
        .ham-menu span{
            height: 2px;
            width: 70%;
            background-color: black;
            border-radius: 25px;
            position: absolute;
            top: 50%;
            left: -80%;
            transform: translate(-50%, -50%);
            transition: .3s ease;
        }
       
    }
    
</style>
<header>
    <div class= "header_content">
        <a href="{{ route('home') }}"><img class="header_logo"   src="{{ asset('image/logo.png') }}" alt="the logo" ></a>
        <div class="words">
            <div class="item">{{ __('messages.architecture') }}</div>
            <div class="item">{{ __('messages.urbanisme') }}</div>
            <div class="item">{{ __('messages.ingenieurie') }}</div>
        </div>
        <div class="nav-links">
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">{{ __('messages.about')}}</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}" style="margin-left: 20px;">{{ __('messages.contact')}}</a>
            <div class="lan_form">
                <form action="{{ route('change.language') }}" method="POST" class="d-inline">
                    @csrf
                    <select name="language" onchange="this.form.submit()">
                        <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>En</option>
                        <option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>Fr</option>
                    </select>
                </form>
            </div>
        </div>
        <div class="hamburger">
            <div class="off-screen-menu">
                    <ul>
                        <div class="line"></div>
                        <li ><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">{{ __('messages.about')}}</a></li>
                        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}" style="margin-left: 20px;">{{ __('messages.contact')}}</a></li>
                    </ul>
            </div>
            <nav>
                <div class="ham-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
            <div class="ham_form">
                <form action="{{ route('change.language') }}" method="POST" class="d-inline">
                    @csrf
                    <select name="language" onchange="this.form.submit()">
                        <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>En</option>
                        <option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>Fr</option>
                    </select>
                </form>
            </div>
        </div>
        
    </div>
    
    <div  class="line"></div>

    <script>
        function changeLanguage(lang) {
            const form = document.getElementById('languageForm');
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'language';
            input.value = lang;
            form.appendChild(input);
            form.submit();
        }
        const hamMenu = document.querySelector('.ham-menu');
        const offscreenMenu = document.querySelector('.off-screen-menu');
        hamMenu.addEventListener('click', () => {
            hamMenu.classList.toggle('active');
            offscreenMenu.classList.toggle('active');
        })
</script>

</header>