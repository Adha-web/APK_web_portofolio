<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>| Portfolio</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

html, body{
scroll-behavior:smooth;
}

.hero{
background:linear-gradient(135deg,#4f46e5,#9333ea);
}

.project-card:hover img{
transform:scale(1.1);
}

.project-card img{
transition:0.4s;
}

</style>

</head>

<body class="bg-gray-950 text-gray-200">

<!-- NAVBAR -->

<nav class="fixed w-full backdrop-blur-md bg-black/40 z-50">

<div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">

<h1 class="text-xl font-bold text-indigo-400">
My Portfolio
</h1>

<button id="menu-btn" class="md:hidden text-2xl text-white">
    <span id="icon">☰</span>
</button>

<div id="menu" class="hidden md:flex space-x-6">

<a href="#home" class="hover:text-indigo-400">Home</a>
<a href="#about" class="hover:text-indigo-400">About</a>
<a href="#skills" class="hover:text-indigo-400">Skills</a>
<a href="#experience" class="hover:text-indigo-400">Experience</a>
<a href="#projects" class="hover:text-indigo-400">Projects</a>
<a href="#contact" class="hover:text-indigo-400">Contact</a>

</div>

</div>

</nav>


<!-- HERO -->

<section id="home" class="hero min-h-screen flex items-center justify-center text-center">

<div data-aos="fade-up">

        @if($user && $user->photo_profile)
            <img src="{{ asset('images/profile.jpeg') }}"
            class="w-44 h-44 rounded-full border-4 border-white shadow-xl mx-auto mb-6 object-cover">
        @else
            <img src="https://via.placeholder.com/150"
            class="w-44 h-44 rounded-full border-4 border-white shadow-xl mx-auto mb-6 object-cover">
        @endif

<h1 class="text-5xl font-bold mb-4">
{{ $user->name }}
</h1>

<p class="text-lg max-w-xl mx-auto">
{{ $user->short_bio }}
</p>

<div class="mt-8">

<a href="#projects"
class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200">
View Portfolio
</a>

</div>

</div>

</section>



<!-- ABOUT -->

<section id="about" class="py-24">

<div class="max-w-6xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-12" data-aos="fade-up">
About Me
</h2>

<div class="grid md:grid-cols-2 gap-12">

<div data-aos="fade-right">

<p class="text-gray-300">
{{ $about->description }}
</p>

<div class="mt-6">

<h3 class="text-indigo-400 font-semibold">
Vision
</h3>

<p class="text-gray-400">
{{ $about->professional_vision }}
</p>

</div>

<div class="mt-6">

<h3 class="text-indigo-400 font-semibold">
Mission
</h3>

<p class="text-gray-400">
{{ $about->mission }}
</p>

</div>

</div>

<div class="bg-gray-900 p-8 rounded-xl shadow-lg" data-aos="fade-left">

<p class="mb-4">
<i class="fa fa-location-dot text-indigo-400"></i>
{{ $about->location }}
</p>

<p>
<i class="fa fa-cake-candles text-indigo-400"></i>
{{ $about->date_of_birth }}
</p>

</div>

</div>

</div>

</section>



<!-- SKILLS -->

<section id="skills" class="py-24 bg-gray-900">

<div class="max-w-6xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-12" data-aos="fade-up">
Skills
</h2>

<div class="grid md:grid-cols-3 gap-8">

@foreach($skills as $skill)

<div class="bg-gray-800 p-6 rounded-xl shadow hover:scale-105 transition" data-aos="zoom-in">

<h3 class="text-lg font-semibold">
{{ $skill->skill_name }}
</h3>

<p class="text-sm text-gray-400">
{{ $skill->proficiency_level }}
</p> 

<p class="text-sm text-gray-400">
{{ $skill->category }}
</p>

<div class="w-full bg-gray-700 h-3 rounded-full mt-3">

<div class="bg-indigo-500 h-3 rounded-full"
style="width: {{ $skill->proficiency_level }}%">
</div>

</div>

</div>

@endforeach

</div>

</div>

</section>



<!-- EXPERIENCE -->

<section id="experience" class="py-24">

<div class="max-w-5xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-16" data-aos="fade-up">
Experience
</h2>

<div class="space-y-10 border-l-2 border-indigo-500 pl-8">

@foreach($experiences as $exp)

<div data-aos="fade-right">

<h3 class="text-xl font-semibold">
{{ $exp->position_title }}
</h3>

<p class="text-indigo-400">
{{ $exp->organization_name }}
</p>

<p class="text-sm text-gray-400">

{{ $exp->start_date }} -
@if($exp->is_current)
Present
@else
{{ $exp->end_date }}
@endif

</p>

<p class="mt-2">
{{ $exp->description }}
</p>

</div>

@endforeach

</div>

</div>

</section>



<!-- PROJECTS -->

<section id="projects" class="py-24 bg-gray-900 scroll-m-24">


<div class="max-w-7xl mx-auto px-6">
    
    <h2 class="text-4xl font-bold text-center mb-16" data-aos="fade-up">
Projects
</h2>

    <div class="grid md:grid-cols-3 gap-10">

        @foreach($projects as $project)

        <div class="project-card overflow-hidden rounded-xl shadow-lg" data-aos="zoom-in">

            {{-- Thumbnail --}}
            <img src="{{ asset('storage/' . $project->thumbnail) }}" 
                 class="w-full h-48 object-cover">

            <div class="p-5">

                {{-- Title --}}
                <h2 class="text-xl font-semibold text-white">
                    {{ $project->project_title }}
                </h2>

                {{-- Type --}}
                <p class="text-sm text-gray-400 mb-2">
                    {{ $project->project_type }}
                </p>

                {{-- Client & Role --}}
                <p class="text-gray-400 text-sm">
                    <span class="font-medium text-white">Client:</span> {{ $project->client_name ?? '-' }}
                </p>

                <p class="text-gray-400 text-sm mb-3">
                    <span class="font-medium text-white">Role:</span> {{ $project->role }}
                </p>

                {{-- Dates --}}
                <p class="text-gray-500 text-xs mb-3">
                    {{ $project->start_date }} - 
                    {{ $project->is_ongoing ? 'Present' : $project->end_date }}
                </p>

                {{-- Description --}}
                <p class="text-gray-300 text-sm mb-4 line-clamp-3">
                    {{ $project->description }}
                </p>

                {{-- Technologies --}}
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach(explode(',', $project->technologies) as $tech)
                        <span class="bg-indigo-500/10 text-white text-xs px-2 py-1 rounded">
                            {{ trim($tech) }}
                        </span>
                    @endforeach
                </div>

                {{-- Links --}}
                <div class="flex gap-3 mt-3">

                    @if($project->project_url)
                    <a href="{{ $project->project_url }}" target="_blank"
                       class="text-sm bg-indigo-500 text-black px-3 py-1 rounded hover:bg-indigo-400">
                        Live
                    </a>
                    @endif

                    @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank"
                       class="text-sm border border-gray-600 px-3 py-1 rounded text-gray-300 hover:bg-gray-800">
                        GitHub
                    </a>
                    @endif

                </div>

            </div>
        </div>
        @endforeach

    </div>
</div>
</section>



<!-- CONTACT -->

<section id="contact" class="py-24">

<div class="max-w-5xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-16" data-aos="fade-up">
Contact
</h2>

<div class="grid md:grid-cols-2 gap-8">

@foreach($contacts as $contact)

@if($contact->is_public)

<div class="bg-gray-900 p-6 rounded-xl flex items-center gap-4" data-aos="fade-up">

<i class="fa fa-address-book text-indigo-400 text-2xl"></i>

<div>

<p class="font-semibold">
{{ $contact->contact_type }}
</p>

<p class="text-gray-400">
{{ $contact->contact_value }}
</p>

</div>

</div>

@endif

@endforeach

</div>

</div>

</section>



<footer class="bg-black py-6 text-center text-gray-500">

<p>
© {{ date('Y') }} | Portofolio Website
</p>

</footer>



<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>

AOS.init({
duration:1000
})

const btn = document.getElementById("menu-btn")
const menu = document.getElementById("menu")
const icon = document.getElementById("icon")

btn.addEventListener("click", () => {

menu.classList.toggle("hidden")

if(icon.textContent === "☰"){
icon.textContent = "✕"
}else{
icon.textContent = "☰"
}

})

</script>


</body>
</html>