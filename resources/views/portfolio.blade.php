<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cv['nama'] }} — Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', 'Segoe UI', sans-serif; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .timeline-line {
            position: absolute;
            left: 1.25rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, #eab308, #0a192f);
        }
    </style>
</head>
<body class="bg-[#0A192F] text-gray-200 antialiased">

    {{-- ========== NAVBAR ========== --}}
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-[#0A192F]/90 backdrop-blur-md border-b border-slate-800 transition-all duration-300">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="#hero" class="text-xl font-bold text-yellow-400 tracking-wide">{{ $cv['nama'] }}</a>

            {{-- Hamburger --}}
            <button id="menu-toggle" class="md:hidden text-gray-300 hover:text-yellow-400 focus:outline-none">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path id="hamburger-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Desktop Menu --}}
            <ul class="hidden md:flex space-x-8 text-sm font-medium">
                <li><a href="#about" class="hover:text-yellow-400 transition">Profil</a></li>
                <li><a href="#skills" class="hover:text-yellow-400 transition">Keterampilan</a></li>
                <li><a href="#education" class="hover:text-yellow-400 transition">Pendidikan</a></li>
                <li><a href="#contact" class="hover:text-yellow-400 transition">Kontak</a></li>
            </ul>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden bg-[#0A192F]/95 border-t border-slate-800">
            <ul class="flex flex-col space-y-4 px-6 py-4 text-sm font-medium">
                <li><a href="#about" class="block hover:text-yellow-400 transition">Profil</a></li>
                <li><a href="#skills" class="block hover:text-yellow-400 transition">Keterampilan</a></li>
                <li><a href="#education" class="block hover:text-yellow-400 transition">Pendidikan</a></li>
                <li><a href="#contact" class="block hover:text-yellow-400 transition">Kontak</a></li>
            </ul>
        </div>
    </nav>

    {{-- ========== HERO SECTION ========== --}}
    <section id="hero" class="min-h-screen flex items-center justify-center relative overflow-hidden">
        {{-- Background decorations --}}
        <div class="absolute top-20 left-10 w-72 h-72 bg-yellow-400/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-blue-500/5 rounded-full blur-3xl"></div>

        <div class="max-w-4xl mx-auto px-6 text-center animate-fade-in-up">
            <p class="text-yellow-400 font-semibold tracking-widest uppercase text-sm mb-4">Halo, saya</p>
            <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-4 leading-tight">{{ $cv['nama'] }}</h1>
            <p class="text-lg md:text-xl text-slate-400 mb-8 max-w-2xl mx-auto">{{ $cv['role'] }}</p>
            <p class="text-base text-slate-400 mb-10 max-w-xl mx-auto leading-relaxed">{{ $cv['profil'] }}</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="#about" class="px-8 py-3 bg-yellow-400 text-[#0A192F] font-bold rounded-lg hover:bg-yellow-300 transform hover:scale-105 transition-all duration-300 shadow-lg shadow-yellow-400/20">
                    Lihat Profil Saya
                </a>
                <a href="#contact" class="px-8 py-3 border-2 border-yellow-400 text-yellow-400 font-bold rounded-lg hover:bg-yellow-400 hover:text-[#0A192F] transform hover:scale-105 transition-all duration-300">
                    Hubungi Saya
                </a>
            </div>
        </div>

        {{-- Scroll indicator --}}
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-float">
            <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </section>

    {{-- ========== ABOUT SECTION ========== --}}
    <section id="about" class="py-24 bg-slate-900/50">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Tentang <span class="text-yellow-400">Saya</span></h2>
                <div class="w-20 h-1 bg-yellow-400 mx-auto rounded-full"></div>
            </div>

            <div class="bg-slate-800/60 rounded-2xl p-8 md:p-10 border border-slate-700 shadow-xl">
                <p class="text-slate-300 leading-relaxed text-lg">{{ $cv['profil'] }}</p>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="flex items-start gap-3">
                        <span class="text-yellow-400 text-xl mt-1">📍</span>
                        <div>
                            <p class="text-sm text-slate-400">Lokasi</p>
                            <p class="text-white font-medium">Jakarta Timur, Indonesia</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-yellow-400 text-xl mt-1">🎓</span>
                        <div>
                            <p class="text-sm text-slate-400">Pendidikan</p>
                            <p class="text-white font-medium">SMK Prestasi Prima — PPLG</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-yellow-400 text-xl mt-1">💡</span>
                        <div>
                            <p class="text-sm text-slate-400">Minat</p>
                            <p class="text-white font-medium">Mobile Dev, Game Dev, Web Dev</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-yellow-400 text-xl mt-1">📚</span>
                        <div>
                            <p class="text-sm text-slate-400">Hobi</p>
                            <p class="text-white font-medium">{{ implode(', ', $cv['hobi']) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== SKILLS SECTION ========== --}}
    <section id="skills" class="py-24">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Keterampilan <span class="text-yellow-400">Teknis</span></h2>
                <div class="w-20 h-1 bg-yellow-400 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($cv['keterampilan'] as $skill)
                    <div class="group bg-slate-800/60 border border-slate-700 rounded-2xl p-6 hover:border-yellow-400/50 hover:shadow-lg hover:shadow-yellow-400/5 transform hover:-translate-y-2 transition-all duration-300">
                        <div class="text-4xl mb-4">{{ $skill['icon'] }}</div>
                        <h3 class="text-lg font-bold text-white group-hover:text-yellow-400 transition mb-2">{{ $skill['nama'] }}</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">{{ $skill['deskripsi'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========== EDUCATION SECTION ========== --}}
    <section id="education" class="py-24 bg-slate-900/50">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Riwayat <span class="text-yellow-400">Pendidikan</span></h2>
                <div class="w-20 h-1 bg-yellow-400 mx-auto rounded-full"></div>
            </div>

            <div class="relative pl-10">
                <div class="timeline-line"></div>

                @foreach ($cv['pendidikan'] as $edu)
                    <div class="relative mb-10 last:mb-0">
                        {{-- Dot --}}
                        <div class="absolute -left-10 top-1 w-10 h-10 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg shadow-yellow-400/20">
                            <svg class="w-5 h-5 text-[#0A192F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>

                        {{-- Card --}}
                        <div class="bg-slate-800/60 border border-slate-700 rounded-2xl p-6 ml-4 hover:border-yellow-400/50 transition-all duration-300">
                            <span class="inline-block px-3 py-1 bg-yellow-400/10 text-yellow-400 text-xs font-bold rounded-full mb-3">{{ $edu['tahun'] }}</span>
                            <h3 class="text-lg font-bold text-white mb-1">{{ $edu['sekolah'] }}</h3>
                            <p class="text-slate-400 text-sm">{{ $edu['lokasi'] }}</p>
                            @if (!empty($edu['jurusan']))
                                <p class="text-yellow-400 text-sm font-medium mt-1">{{ $edu['jurusan'] }}</p>
                            @endif
                            <p class="text-slate-400 text-sm mt-2">{{ $edu['deskripsi'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========== CONTACT / FOOTER ========== --}}
    <section id="contact" class="py-24">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Hubungi <span class="text-yellow-400">Saya</span></h2>
                <div class="w-20 h-1 bg-yellow-400 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Phone --}}
                <a href="tel:{{ $cv['kontak']['telepon'] }}" class="group bg-slate-800/60 border border-slate-700 rounded-2xl p-6 text-center hover:border-yellow-400/50 hover:shadow-lg hover:shadow-yellow-400/5 transform hover:-translate-y-2 transition-all duration-300">
                    <div class="w-14 h-14 bg-yellow-400/10 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-yellow-400/20 transition">
                        <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-slate-400 mb-1">Telepon</p>
                    <p class="text-white font-medium">{{ $cv['kontak']['telepon'] }}</p>
                </a>

                {{-- Email --}}
                <a href="mailto:{{ $cv['kontak']['email'] }}" class="group bg-slate-800/60 border border-slate-700 rounded-2xl p-6 text-center hover:border-yellow-400/50 hover:shadow-lg hover:shadow-yellow-400/5 transform hover:-translate-y-2 transition-all duration-300">
                    <div class="w-14 h-14 bg-yellow-400/10 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-yellow-400/20 transition">
                        <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-slate-400 mb-1">Email</p>
                    <p class="text-white font-medium text-sm break-all">{{ $cv['kontak']['email'] }}</p>
                </a>

                {{-- Instagram --}}
                <a href="https://instagram.com/rasya.alriza" target="_blank" class="group bg-slate-800/60 border border-slate-700 rounded-2xl p-6 text-center hover:border-yellow-400/50 hover:shadow-lg hover:shadow-yellow-400/5 transform hover:-translate-y-2 transition-all duration-300">
                    <div class="w-14 h-14 bg-yellow-400/10 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-yellow-400/20 transition">
                        <svg class="w-6 h-6 text-yellow-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-slate-400 mb-1">Instagram</p>
                    <p class="text-white font-medium">{{ $cv['kontak']['instagram'] }}</p>
                </a>
            </div>
        </div>
    </section>

    {{-- ========== FOOTER ========== --}}
    <footer class="border-t border-slate-800 py-8">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <p class="text-slate-500 text-sm">&copy; {{ date('Y') }} <span class="text-yellow-400 font-semibold">{{ $cv['nama'] }}</span>. All rights reserved.</p>
        </div>
    </footer>

    {{-- ========== SCRIPTS ========== --}}
    <script>
        // Mobile menu toggle
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu on link click
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg', 'shadow-black/20');
            } else {
                navbar.classList.remove('shadow-lg', 'shadow-black/20');
            }
        });

        // Scroll animation observer
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('#about, #skills, #education, #contact').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(section);
        });
    </script>
</body>
</html>
