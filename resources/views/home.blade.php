<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>| Portfolio</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

html{
scroll-behavior:smooth;
}

.hero-bg{
background:linear-gradient(135deg,#4f46e5,#9333ea);
}

.project-card:hover .overlay{
opacity:1;
}

.overlay{
opacity:0;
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

<div class="space-x-6 hidden md:block">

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

<section id="home" class="hero-bg min-h-screen flex items-center justify-center text-center">

<div>
        @if($user->photo_profile)
            <img src="{{ asset('images/banteng.png') }}" class="w-44 h-44 rounded-full border-4 border-white shadow-xl mx-auto mb-6">
        @else
            <img src="https://via.placeholder.com/150" class="w-44 h-44 rounded-full border-4 border-white shadow-xl mx-auto mb-6">
        @endif

<h1 class="text-5xl font-bold mb-4">
{{ $user->full_name }}
</h1>

<p class="text-lg max-w-xl mx-auto text-gray-200">
{{ $user->short_bio }}
</p>

<div class="mt-8 flex justify-center gap-4">

<a href="#projects"
class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200">
View Portfolio
</a>

<!-- <a href="/cv.pdf"
class="border border-white px-6 py-3 rounded-lg hover:bg-white hover:text-indigo-600">
Download CV
</a> -->

</div>

</div>

</section>


<!-- ABOUT -->

<section id="about" class="py-24">

<div class="max-w-6xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-12">
About Me
</h2>

<div class="grid md:grid-cols-2 gap-12">

<div>

<p class="text-gray-300 leading-relaxed">
{{ $about->description }}
</p>

<div class="mt-8">

<h3 class="text-xl font-semibold text-indigo-400">Vision</h3>
<p class="text-gray-400 mt-2">
{{ $about->professional_vision }}
</p>

</div>

<div class="mt-6">

<h3 class="text-xl font-semibold text-indigo-400">Mission</h3>
<p class="text-gray-400 mt-2">
{{ $about->mission }}
</p>

</div>

</div>

<div class="bg-gray-900 p-8 rounded-xl shadow-lg">

<p class="mb-4">
<i class="fa-solid fa-location-dot text-indigo-400"></i>
{{ $about->location }}
</p>

<p>
<i class="fa-solid fa-cake-candles text-indigo-400"></i>
{{ $about->date_of_birth }}
</p>

</div>

</div>

</div>

</section>



<!-- SKILLS -->

<section id="skills" class="py-24 bg-gray-900">

<div class="max-w-6xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-14">
Skills
</h2>

<div class="grid md:grid-cols-3 gap-8">

@foreach($skills as $skill)

<div class="bg-gray-800 p-6 rounded-xl shadow hover:scale-105 transition">

<h3 class="text-xl font-semibold mb-1">
{{ $skill->skill_name }}
</h3>

<p class="text-sm text-gray-400 mb-3">
{{ $skill->category }}
</p>

<div class="w-full bg-gray-700 h-3 rounded-full">

<div class="bg-indigo-500 h-3 rounded-full"
style="width: {{ $skill->proficiency_level }}%">
</div>

</div>

<p class="text-sm mt-2 text-gray-400">
{{ $skill->proficiency_level }}%
</p>

</div>

@endforeach

</div>

</div>

</section>



<!-- EXPERIENCE -->

<section id="experience" class="py-24">

<div class="max-w-5xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-16">
Experience
</h2>

<div class="space-y-10 border-l-2 border-indigo-500 pl-8">

@foreach($experiences as $exp)

<div>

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

<p class="mt-2 text-gray-300">
{{ $exp->description }}
</p>

</div>

@endforeach

</div>

</div>

</section>



<!-- PROJECTS -->

<section id="projects" class="py-24 bg-gray-900">

<div class="max-w-7xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-16">
Projects
</h2>

<div class="grid md:grid-cols-3 gap-10">

@foreach($projects as $project)

<div class="relative project-card rounded-xl overflow-hidden shadow-lg">

<img src="{{ asset('storage/'.$project->thumbnail) }}"
class="w-full h-56 object-cover">

<div class="overlay absolute inset-0 bg-black/80 flex flex-col justify-center items-center text-center p-6">

<h3 class="text-xl font-bold">
{{ $project->project_title }}
</h3>

<p class="text-sm mt-2">
{{ $project->description }}
</p>

<div class="mt-4 flex gap-4">

@if($project->project_url)
<a href="{{ $project->project_url }}"
class="text-indigo-400">
Live
</a>
@endif

@if($project->github_url)
<a href="{{ $project->github_url }}"
class="text-white">
Github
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

<h2 class="text-4xl font-bold text-center mb-16">
Contact
</h2>

<div class="grid md:grid-cols-2 gap-8">

@foreach($contacts as $contact)

@if($contact->is_public)

<div class="bg-gray-900 p-6 rounded-xl flex items-center gap-4">

<i class="fa-solid fa-address-book text-indigo-400 text-2xl"></i>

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



<!-- FOOTER -->

<footer class="bg-black py-6 text-center text-gray-500">

<p>
© {{ date('Y') }}  | Portfolio Website
</p>

</footer>


</body>
</html>







<!-- PROJECTS -->

<section id="projects" class="py-24 bg-gray-900">

<div class="max-w-7xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-16" data-aos="fade-up">
Projects
</h2>

<div class="grid md:grid-cols-3 gap-10">

@foreach($projects as $project)

<div class="project-card overflow-hidden rounded-xl shadow-lg" data-aos="zoom-in">

<img src="{{ asset('storage/'.$project->thumbnail) }}"
class="w-full h-56 object-cover">

<div class="p-6 bg-gray-800">

<h3 class="font-semibold text-lg">
{{ $project->project_title }}
</h3>

<p class="text-sm text-gray-400 mt-2">
{{ $project->description }}
</p>

<div class="mt-4 flex gap-4">

@if($project->project_url)
<a href="{{ $project->project_url }}" class="text-indigo-400">
Live
</a>
@endif

@if($project->github_url)
<a href="{{ $project->github_url }}" class="text-white">
Github
</a>
@endif

</div>

</div>

</div>

@endforeach

</div>

</div>

</section>




