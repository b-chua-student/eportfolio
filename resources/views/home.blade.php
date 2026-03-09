<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  </head>
  <body>
    <div class="main" style="display: flex; flex-direction: row; z-index: -10;">

        <div class="p-5 position-absolute d-flex end-0 top-0 h-100 w-50 justify-content-center align-items-center" style="z-index: 1; right: 0;">
            <div class="flex-column h-auto">
                <a href="#home" class="text-decoration-none text-dark">
                    <p class="py-5" style="font-size: 16px">+ HOME</p>
                </a>
                <a href="#skills" class="text-decoration-none text-dark">
                    <p class="py-5" style="font-size: 16px">+ SKILLS</p>
                </a>
                <a href="#projects" class="text-decoration-none text-dark">
                    <p class="py-5" style="font-size: 16px">+ PROJECTS</p>
                </a>
                <a href="#education" class="text-decoration-none text-dark">
                    <p class="py-5" style="font-size: 16px">+ EDUCATION</p>
                </a>
                <a href="#contact" class="text-decoration-none text-dark">
                    <p class="py-5" style="font-size: 16px">+ CONTACT</p>
                </a>
            </div>
        </div>

        <div id="home" class="p-xxl position-relative" style="min-width: 100vw; height: 100vh; z-index: 0; background-color: transparent">
            <img class="position-absolute w-100" src="{{ asset('assets/schematic_1_white.png')}}" alt="wireframe of CPU architecture" style="padding-left: 500px;"/>
            <div class="d-flex flex-column h-100">
                <div class="mt-auto">
                    <h1 class="h-xl">{{ $me->get(0)->name }}</h1>
                    <p>{{ $me->get(0)->description}}</p>
                </div>
            </div>
        </div>

        <div id="skills" class="p-xxl position-relative" style="min-width: 100vw; height: 100vh; z-index: 0">
            <img class="position-absolute w-75" src="{{ asset('assets/schematic_2_white.png')}}" alt="wireframe of CPU architecture" style="z-index: -1; margin-bottom: 50px; padding-left:500px"/>
            <div class="d-flex flex-column h-100">
                <div>
                    <h1 class="h-xl">{{ ucfirst($skills->first()->getTable()) }}</h1>
                </div>
                <div class="py-5 d-flex flex-column h-100 w-25">
                    <p class="d-flex justify-content-center">{{ $skills->get(0)->name }}</p>
                    <button type="btn" class="btn btn-outline-dark rounded-pill p-4 justify-content-center my-3">
                    <img src="{{ $skills->get(0)->techStacks->get(0)?->badge_url }}" alt="C Badge">
                    {{ $skills->get(0)->techStacks->get(0)?->name }}
                    </button>
                    <p class="d-flex justify-content-center">{{ $skills->get(1)->name }}</p>
                    <button type="btn" class="btn btn-outline-dark rounded-pill p-4 justify-content-center my-3">
                    <img src="{{ $skills->get(1)->techStacks->get(0)?->badge_url }}" alt="C Badge">
                    {{ $skills->get(1)->techStacks->get(0)?->name }}</button>
                    <p class="d-flex justify-content-center">{{ $skills->get(2)->name }}</p>
                    <button type="btn" class="btn btn-outline-dark rounded-pill p-4 justify-content-center my-3">
                    <img src="{{ $skills->get(2)->techStacks->get(0)?->badge_url }}" alt="C Badge">
                    {{ $skills->get(2)->techStacks->get(0)?->name }}</button>
                    <button type="btn" class="btn btn-outline-dark rounded-pill p-4 justify-content-center my-3">
                    <img src="{{ $skills->get(2)->techStacks->get(1)?->badge_url }}" alt="C Badge">
                    {{ $skills->get(2)->techStacks->get(1)?->name }}</button>
                </div>
            </div>
        </div>

        <div id="projects" class="p-xxl position-relative" style="min-width: 100vw; height: 100vh; z-index: 0">
            <img class="position-absolute w-50" src="{{ asset('assets/schematic_3_white.png')}}" alt="wireframe of CPU architecture" style="z-index: -1; margin-bottom: 50px;"/>
            <div class="d-flex flex-column h-100">
                <div>
                    <h1 class="h-xl">{{ ucfirst($projects->first()->getTable()) }}</h1>
                </div>
                <div class="py-5 d-flex flex-column h-100 w-25">
                    <p class="d-flex justify-content-center">{{ $projects->first()->skills->get(0)?->name}}</p>
                    <button type="btn" class="btn btn-outline-dark rounded-pill p-4 justify-content-center my-3">{{ $projects->get(0)->name }}</button>
                </div>
            </div>
        </div>

        <div id="education" class="p-xxl position-relative" style="min-width: 100vw; height: 100vh; z-index: 0">
            <img class="position-absolute w-100" src="{{ asset('assets/schematic_4_white.png')}}" alt="wireframe of CPU architecture" style="z-index: -1; margin-top: 50px; padding-left:500px"/>
            <div class="d-flex flex-column h-100">
                <div>
                    <h1 class="h-xl">Education</h1>
                </div>
                <div class="py-5 d-flex flex-column h-100 w-25">
                    <button type="btn" class="btn btn-outline-dark rounded-pill p-4 justify-content-center my-3">{{ $me->get(0)->education }}</button>
                </div>
            </div>
        </div>

        <div id="contact" class="p-xxl position-relative" style="min-width: 100vw; height: 100vh; z-index: 0">
            <img class="position-absolute w-75" src="{{ asset('assets/schematic_5_white.png')}}" alt="wireframe of CPU architecture" style="z-index: -1; margin-bottom: 50px; padding-left:500px"/>
            <div class="d-flex flex-column h-100">
                <div>
                    <h1 class="h-xl">Contact</h1>
                </div>
                <div class="py-5 d-flex flex-column h-100 w-25">
                    <button type="btn" class="btn btn-outline-dark rounded-pill p-4 justify-content-center my-3">{{ $me->get(0)->email }}</button>
                </div>
            </div>
        </div>

    </div>
    <script src="index.js"></script>
  </body>
</html>

