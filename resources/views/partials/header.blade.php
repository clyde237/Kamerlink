<header class="w-full bg-white border-b border-gray-100 sticky top-0 z-50">
    <nav class="w-full px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-8">
                <div class="flex items-center justify-center font-['Pacifico'] text-2xl text-primary">
                    <img src="{{asset('images/logo.png')}}" alt="" class="w-20 h-20 rounded-full object-cover">
                    FKBF KamerLink
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'px-4 py-2 bg-blue-100 text-primary rounded-button' : 'text-gray-600 hover:text-gray-900' }} whitespace-nowrap">
                        Accueil
                    </a>
                    <a href="{{ route('offres-accueil') }}"
                       class="{{ request()->routeIs('offres-accueil') ? 'px-4 py-2 bg-blue-100 text-primary rounded-button' : 'text-gray-600 hover:text-gray-900' }} whitespace-nowrap">
                        Offres
                    </a>
                    <a href="{{ route('a-propos') }}"
                       class="{{ request()->routeIs('a-propos') ? 'px-4 py-2 bg-blue-100 text-primary rounded-button' : 'text-gray-600 hover:text-gray-900' }} whitespace-nowrap">
                        À propos
                    </a>
                    <a href="{{ route('contact') }}"
                       class="{{ request()->routeIs('contact') ? 'px-4 py-2 bg-blue-100 text-primary rounded-button' : 'text-gray-600 hover:text-gray-900' }} whitespace-nowrap">
                        Contact
                    </a>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 whitespace-nowrap !rounded-button">Connexion</a>
                <a href="{{ route('decision') }}" class="bg-primary text-white px-6 py-2 hover:bg-blue-600 whitespace-nowrap !rounded-button">S'inscrire</a>
            </div>
        </div>
    </nav>
</header>
