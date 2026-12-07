@extends('layouts.user.user')

@section('title', 'Pilih Paket')

@section('content')

<style>
/* HERO */
.hero-section{
    position: relative;
    height: 480px;
    overflow: hidden;
}

.hero-section img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(45%);
}

.hero-overlay{
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
}

.hero-content{
    color: white;
    max-width: 600px;
}

.hero-content h1{
    font-size: 52px;
    font-weight: 700;
    line-height: 1.1;
}

.hero-content p{
    font-size: 16px;
    opacity: .9;
}

/* PACKAGE */
.package-section{
    margin-top: -90px;
    position: relative;
    z-index: 10;
}

.package-card{
    border: none;
    border-radius: 24px;
    overflow: hidden;
    transition: .3s;
    background: white;
}

.package-card:hover{
    transform: translateY(-6px);
}

.package-image{
    height: 190px;
    overflow: hidden;
}

.package-image img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .3s;
}

.package-card:hover img{
    transform: scale(1.05);
}

.package-body{
    padding: 22px;
}

.package-badge{
    display: inline-block;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
    background: #fff3cd;
    color: #856404;
    margin-bottom: 14px;
}

.package-title{
    font-size: 22px;
    font-weight: 700;
}

.package-price{
    font-size: 30px;
    font-weight: 700;
    color: #f0ad00;
}

.package-list{
    padding-left: 18px;
    margin-top: 18px;
}

.package-list li{
    margin-bottom: 8px;
    color: #6c757d;
    font-size: 14px;
}

.package-footer{
    margin-top: 24px;
}

.btn-package{
    border-radius: 14px;
    padding: 12px;
    font-weight: 600;
}

/* INFO */
.info-box{
    border-radius: 20px;
    background: #fff;
    padding: 30px;
}

/* MOBILE */
@media(max-width:768px){

    .hero-section{
        height: 260px;
    }

    .hero-content{
        text-align: center;
        margin: auto;
        padding: 0 20px;
    }

    .hero-content h1{
        font-size: 30px;
    }

    .hero-content p{
        font-size: 13px;
    }

    .package-section{
        margin-top: -40px;
    }

    .package-image{
        height: 140px;
    }

    .package-body{
        padding: 16px;
    }

    .package-title{
        font-size: 18px;
    }

    .package-price{
        font-size: 24px;
    }

    .package-list li{
        font-size: 12px;
    }

    .btn-package{
        font-size: 13px;
        padding: 10px;
    }
}
</style>


{{-- USER PACKAGES --}}
{{-- ========================= --}}
{{-- USER SUDAH PUNYA PACKAGE --}}
{{-- ========================= --}}
@if($userPackages->count())

<div class="container main-section pb-5">

    {{-- MY PACKAGE --}}
    <div class="mb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">
                    My Driving Package
                </h2>

                <p class="text-muted mb-0">
                    Continue your driving lessons
                </p>

            </div>

        </div>

        <div class="row g-4">

            @foreach($userPackages as $item)

            <div class="col-lg-4">

                <div class="card shadow package-card h-100 border-0">

                    {{-- IMAGE --}}
                    <div class="package-image">

                        <img src="{{ asset($item->package_id == '1'
                        ? 'images/driving_course/ac.jpg'
                        : 'images/driving_course/non_ac.jpg')
                         }}">

                    </div>

                    {{-- BODY --}}
                    <div class="package-body d-flex flex-column h-100">

                        <div class="d-flex justify-content-between align-items-start mb-3">

                            <div>

                                <div class="package-badge">

                                    {{ ucfirst($item->status) }}

                                </div>

                                <div class="package-title">

                                    {{ ucfirst($item->package->transmission_type) }}
                                    {{ strtoupper(str_replace('_', ' ', $item->package->ac_type)) }}

                                </div>

                            </div>

                            <span class="badge bg-dark px-3 py-2">

                                {{ $item->remaining_hours }} Jam

                            </span>

                        </div>

                        {{-- CAR --}}
                        <div class="mb-3">

                            {{-- <small class="text-muted d-block">
                                Car
                            </small> --}}

                            <h6 class="fw-bold mb-0">

                                {{-- {{ $item->car->name }} --}}

                            </h6>

                        </div>

                        {{-- TUTOR --}}
                        <div class="mb-4">

                            {{-- <small class="text-muted d-block">
                                Instructor
                            </small> --}}

                            <h6 class="fw-bold mb-0">

                                {{-- {{ $item->tutor->name }} --}}

                            </h6>

                        </div>

                        {{-- PROGRESS --}}
                        <div class="mb-4">

                            <div class="d-flex justify-content-between mb-2">

                                <small class="text-muted">
                                    Jam Tersisa
                                </small>

                                <small class="fw-semibold">

                                    {{ $item->remaining_hours }}
                                    /
                                    {{ $item->package->total_hours }} Jam

                                </small>

                            </div>

                            <div class="progress"
                                 style="height:10px; border-radius:50px;">

                                <div class="progress-bar bg-warning"
                                     style="
                                     width:
                                     {{ ($item->remaining_hours / $item->package->total_hours) * 100 }}%;
                                     ">
                                </div>

                            </div>

                        </div>

                        {{-- BUTTON --}}
                        <div class="mt-auto">

                            @if($item->status != 'cancelled')

                            <a href="{{ route('driving.session.form', $item->id) }}"
                               class="btn btn-warning w-100 btn-package">

                                Continue Session

                            </a>

                            @else

                            <button class="btn btn-secondary w-100 btn-package"
                                    disabled>

                                Package Cancelled

                            </button>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

    {{-- SESSION HISTORY --}}
    <div>

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">
                    Driving Session History
                </h2>

                <p class="text-muted mb-0">
                    All your submitted driving sessions
                </p>

            </div>

        </div>

        <div class="row g-4">

            @foreach($drivingSessions as $session)

            <div class="col-lg-4 col-md-6">

                <div class="card shadow border-0 package-card h-100">

                    <div class="package-body">

                        {{-- STATUS --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span class="
                                badge
                                @if($session->status == 'scheduled')
                                    bg-warning text-dark
                                @elseif($session->status == 'completed')
                                    bg-success
                                @else
                                    bg-danger
                                @endif
                                px-3 py-2
                            ">

                                {{ ucfirst($session->status) }}

                            </span>

                            <span class="badge bg-dark">

                                {{ $session->used_hours }} Jam

                            </span>

                        </div>

                        {{-- DATE --}}
                        <div class="mb-3">

                            <small class="text-muted d-block">
                                Schedule
                            </small>

                            <h6 class="fw-bold mb-0">

                                {{ \Carbon\Carbon::parse($session->session_date)->format('d M Y - H:i') }}

                            </h6>

                        </div>

                        {{-- CAR --}}
                        <div class="mb-3">

                            <small class="text-muted d-block">
                                Car
                            </small>

                            <h6 class="fw-bold mb-0">

                                {{ $session->car->name }}

                            </h6>

                        </div>

                        {{-- TUTOR --}}
                        <div class="mb-3">

                            <small class="text-muted d-block">
                                Instructor
                            </small>

                            <h6 class="fw-bold mb-0">

                                {{ $session->tutor->name }}

                            </h6>

                        </div>

                        {{-- NOTE --}}
                        <div>

                            <small class="text-muted d-block">
                                Note
                            </small>

                            <p class="mb-0">

                                {{ $session->note }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>

{{-- ========================= --}}
{{-- USER BELUM PUNYA PACKAGE --}}
{{-- ========================= --}}
@else


{{-- HERO --}}
<div class="hero-section">
    <img src="{{ asset('images/dashboard-driving-course.jpg') }}">

    <div class="hero-overlay">
        <div class="container">
            <div class="hero-content">
                <h1>
                    Belajar Mengemudi dengan Percaya Diri
                </h1>

                <p class="mt-3">
                   Kursus mengemudi profesional yang dirancang untuk mengutamakan keamanan, kenyamanan, dan keterampilan berkendara di jalan raya.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- PACKAGE --}}
<div class="container package-section pb-5">

    <div class="row justify-content-center g-4">

        @foreach($packages as $package)

        <div class="col-lg-5 col-md-6">

            <div class="card shadow package-card h-full">

                {{-- IMAGE --}}
                <div class="package-image">

                    <img src="{{ asset(
                        $package->ac_type == 'ac'
                        ? 'images/driving_course/ac.jpg'
                        : 'images/driving_course/non_ac.jpg'
                    ) }}">

                    <p>{{ $package->ac_type }}</p>

                </div>

                {{-- BODY --}}
                <div class="package-body d-flex flex-column h-100">

                    <div class="package-badge">

                        {{ $package->ac_type == 'ac'
                            ? 'Premium Package'
                            : 'Economy Package' }}

                    </div>

                    <div class="package-title">

                        Paket
                        {{ strtoupper(str_replace('_',' ',$package->ac_type)) }}

                    </div>

                    <div class="package-price mt-2">

                        Rp {{ number_format($package->price,0,',','.') }}

                    </div>

                    <ul class="package-list flex-grow-1">

                        <li>
                            {{ $package->total_hours }}
                            Jam Belajar Mengemudi
                        </li>

                        <li>
                            {{ $package->ac_type == 'ac'
                                ? 'Mobil AC'
                                : 'Mobil Non AC' }}
                        </li>

                        <li>
                            Pilih Mobil Sendiri
                        </li>

                        <li>
                            Pilih Instruktur Sendiri
                        </li>

                        <li>
                            Jadwal Fleksibel
                        </li>

                    </ul>

                    <div class="package-footer">

                        <form
                            action="{{ route('register.course', $package->id) }}"
                            method="GET">

                            <button
                                class="btn btn-warning w-100 btn-package">

                                Pilih Paket

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>





{{-- HERO + PACKAGE SECTION LU TARO DISINI --}}
{{-- YANG KARTU PACKAGE ITU --}}
{{-- jadi user cuma bisa beli kalau belum punya package --}}

@endif





@endsection