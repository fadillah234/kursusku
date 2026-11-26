@extends('layouts.app')

@section('content')

<div class="enrollment-page">
    <div class="enrollment-wrapper">

        <!-- ================= BAGIAN KIRI ================= -->
        <div class="enrollment-hero">

            <div class="hero-circle circle-one"></div>
            <div class="hero-circle circle-two"></div>

            <div class="hero-content">
                <span class="hero-label">KURSUSKU EDUCATION</span>

                <h1>
                    Tambah
                    <span>Enrollment</span>
                </h1>

                <p>
                    Daftarkan peserta ke dalam kursus
                    yang mereka pilih dan mulai
                    perjalanan belajar bersama.
                </p>

                <div class="hero-line"></div>

                <!-- Ilustrasi -->
                <div class="learning-illustration">

                    <div class="book-stack">
                        <div class="book book-one"></div>
                        <div class="book book-two"></div>
                        <div class="book book-three"></div>
                    </div>

                    <div class="laptop">
                        <div class="laptop-screen">
                            <div class="screen-top">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <div class="screen-code">
                                <span class="code-line long"></span>
                                <span class="code-line short"></span>
                                <span class="code-line medium"></span>
                                <span class="code-line long"></span>
                                <span class="code-line short"></span>
                                <span class="code-line medium"></span>
                                <span class="code-line long"></span>
                            </div>
                        </div>

                        <div class="laptop-base"></div>
                    </div>

                    <div class="plant">
                        <div class="plant-leaf leaf-one"></div>
                        <div class="plant-leaf leaf-two"></div>
                        <div class="plant-leaf leaf-three"></div>
                        <div class="plant-pot"></div>
                    </div>

                    <div class="floating-badge">
                        <span>✦</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= BAGIAN FORM ================= -->
        <div class="enrollment-main">

            <!-- Header -->
            <div class="enrollment-heading">

                <div class="heading-icon">
                    <span>♧</span>
                </div>

                <div class="heading-text">
                    <span class="heading-eyebrow">REGISTRASI KURSUS</span>

                    <h2>Tambah Enrollment</h2>

                    <p>
                        Pilih peserta dan kursus untuk mendaftarkan mereka.
                    </p>
                </div>

                <a href="{{ route('enrollments.index') }}"
                   class="back-button">
                    <span>←</span>
                    Kembali
                </a>
            </div>

            <!-- Form Card -->
            <div class="enrollment-card">

                <form action="{{ route('enrollments.store') }}"
                      method="POST">

                    @csrf

                    <div class="form-section">

                        <!-- PARTICIPANT -->
                        <div class="form-group">

                            <label for="participant_id">
                                <span class="field-icon">
                                    ♟
                                </span>
                                Participant
                            </label>

                            <select
                                name="participant_id"
                                id="participant_id"
                                class="enrollment-select @error('participant_id') is-invalid @enderror"
                                required
                            >
                                <option value="">
                                    -- Pilih Participant --
                                </option>

                                @foreach ($participants as $participant)
                                    <option
                                        value="{{ $participant->id }}"
                                        {{ old('participant_id') == $participant->id ? 'selected' : '' }}
                                    >
                                        {{ $participant->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('participant_id')
                                <div class="form-error">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="field-hint">
                                <span>ⓘ</span>
                                Pilih peserta yang akan mengikuti kursus.
                            </div>

                        </div>

                        <!-- COURSE -->
                        <div class="form-group">

                            <label for="course_id">
                                <span class="field-icon">
                                    🎓
                                </span>
                                Course
                            </label>

                            <select
                                name="course_id"
                                id="course_id"
                                class="enrollment-select @error('course_id') is-invalid @enderror"
                                required
                            >
                                <option value="">
                                    -- Pilih Course --
                                </option>

                                @foreach ($courses as $course)
                                    <option
                                        value="{{ $course->id }}"
                                        {{ old('course_id') == $course->id ? 'selected' : '' }}
                                    >
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('course_id')
                                <div class="form-error">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="field-hint">
                                <span>ⓘ</span>
                                Pilih kursus yang akan diikuti peserta.
                            </div>

                        </div>

                    </div>

                    <!-- FOOTER BUTTON -->
                    <div class="enrollment-footer">

                        <a href="{{ route('enrollments.index') }}"
                           class="btn-cancel">
                            <span>↻</span>
                            Batal
                        </a>

                        <button type="submit" class="btn-save">
                            <span class="save-icon">▣</span>
                            Simpan Enrollment
                            <span class="save-arrow">→</span>
                        </button>

                    </div>

                </form>

            </div>

            <!-- Footer -->
            <div class="enrollment-footer-text">
                <span>© 2026 KursusKu</span>
                <span class="footer-divider">|</span>
                <span class="footer-heart">♥</span>
                <span>Belajar & Berkembang Bersama</span>
            </div>

        </div>
    </div>
</div>


<style>

/* =========================================
   MAIN BACKGROUND
========================================= */

.enrollment-page {
    min-height: 80vh;
    padding: 40px 25px;

    background:
        radial-gradient(circle at 5% 10%, #d4edff 0, transparent 25%),
        radial-gradient(circle at 95% 90%, #c5e5ff 0, transparent 30%),
        linear-gradient(135deg, #f4faff, #e8f4ff);

    overflow: hidden;
}

.enrollment-wrapper {
    max-width: 1450px;
    margin: auto;

    display: grid;
    grid-template-columns: 350px 1fr;
    gap: 35px;

    align-items: center;
}


/* =========================================
   LEFT SIDE
========================================= */

.enrollment-hero {
    position: relative;
    min-height: 570px;

    display: flex;
    align-items: center;

    padding: 30px 15px;
    overflow: hidden;
}

.hero-content {
    width: 100%;
    position: relative;
    z-index: 2;
}

.hero-label {
    display: inline-block;

    color: #1684ed;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;

    margin-bottom: 18px;
}

.enrollment-hero h1 {
    font-size: 46px;
    font-weight: 800;
    line-height: 1.15;

    color: #153456;
    margin-bottom: 20px;
}

.enrollment-hero h1 span {
    display: block;
    color: #1285f2;
}

.enrollment-hero p {
    max-width: 300px;

    font-size: 16px;
    line-height: 1.8;

    color: #607c9d;
}

.hero-line {
    width: 100px;
    height: 5px;

    border-radius: 20px;
    background: linear-gradient(90deg, #0785f5, #8dd2ff);

    margin-top: 25px;
}


/* Background circles */

.hero-circle {
    position: absolute;
    border-radius: 50%;
    background: rgba(65, 163, 255, .10);
}

.circle-one {
    width: 270px;
    height: 270px;

    top: 10px;
    right: -100px;
}

.circle-two {
    width: 120px;
    height: 120px;

    bottom: 60px;
    left: -80px;
}


/* =========================================
   LEARNING ILLUSTRATION
========================================= */

.learning-illustration {
    position: relative;

    height: 260px;
    margin-top: 40px;
}

/* Books */

.book-stack {
    position: absolute;
    bottom: 25px;
    left: 0;

    width: 125px;
    height: 100px;
}

.book {
    position: absolute;
    width: 120px;
    height: 24px;

    border-radius: 6px;
    box-shadow: 0 5px 10px rgba(28, 93, 166, .12);
}

.book-one {
    bottom: 0;
    background: linear-gradient(90deg, #0877df, #53b2ff);
}

.book-two {
    bottom: 27px;
    left: 8px;

    background: linear-gradient(90deg, #55b5ff, #a1d9ff);
}

.book-three {
    bottom: 54px;
    left: 15px;

    background: linear-gradient(90deg, #1788ef, #72c4ff);
}


/* Laptop */

.laptop {
    position: absolute;

    bottom: 25px;
    left: 70px;

    width: 250px;
    transform: rotate(-8deg);
    z-index: 2;
}

.laptop-screen {
    height: 155px;

    background: #173454;
    border: 8px solid #285889;

    border-radius: 13px 13px 5px 5px;

    box-shadow: 0 12px 25px rgba(24, 70, 120, .25);
    overflow: hidden;
}

.screen-top {
    height: 22px;

    background: #244b72;

    display: flex;
    align-items: center;
    gap: 5px;

    padding-left: 10px;
}

.screen-top span {
    width: 6px;
    height: 6px;

    border-radius: 50%;
    background: #5bc1ff;
}

.screen-top span:nth-child(2) {
    background: #83d1ff;
}

.screen-top span:nth-child(3) {
    background: #b0e3ff;
}

.screen-code {
    padding: 12px;
}

.code-line {
    display: block;
    height: 5px;

    border-radius: 5px;
    margin-bottom: 9px;

    background: #42b5ff;
}

.code-line.long {
    width: 75%;
}

.code-line.medium {
    width: 55%;
    background: #768cff;
}

.code-line.short {
    width: 35%;
    background: #75d4bc;
}

.laptop-base {
    width: 275px;
    height: 13px;

    margin-left: -20px;

    background: linear-gradient(180deg, #8bcaff, #3d82c9);

    border-radius: 2px 2px 15px 15px;
}


/* Plant */

.plant {
    position: absolute;
    right: 5px;
    bottom: 35px;

    width: 75px;
    height: 120px;

    z-index: 3;
}

.plant-leaf {
    position: absolute;

    width: 25px;
    height: 50px;

    background: #37b8a6;
    border-radius: 100% 0 100% 0;
}

.leaf-one {
    top: 5px;
    left: 22px;
    transform: rotate(-35deg);
}

.leaf-two {
    top: 18px;
    right: 5px;
    transform: rotate(35deg);
    background: #6ad0b7;
}

.leaf-three {
    top: 30px;
    left: 10px;
    transform: rotate(-65deg);
    background: #20a994;
}

.plant-pot {
    position: absolute;
    bottom: 0;
    left: 18px;

    width: 42px;
    height: 38px;

    background: linear-gradient(135deg, #69c4ff, #1984e7);

    border-radius: 5px 5px 15px 15px;
}


/* Floating badge */

.floating-badge {
    position: absolute;

    top: 0;
    right: 10px;

    width: 58px;
    height: 58px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: linear-gradient(135deg, #35b4ff, #0873e5);

    border-radius: 17px;
    box-shadow: 0 12px 25px rgba(0, 116, 225, .22);

    transform: rotate(8deg);
}

.floating-badge span {
    color: white;
    font-size: 27px;
}


/* =========================================
   FORM HEADER
========================================= */

.enrollment-main {
    position: relative;
    z-index: 5;
}

.enrollment-heading {
    display: flex;
    align-items: center;
    gap: 18px;

    margin-bottom: 25px;
}

.heading-icon {
    width: 75px;
    height: 75px;
    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    background: linear-gradient(135deg, #1894ff, #0565d7);

    border-radius: 23px;

    box-shadow: 0 12px 25px rgba(0, 113, 225, .22);
}

.heading-icon span {
    color: white;
    font-size: 34px;
}

.heading-text {
    border-left: 3px solid #1688f2;
    padding-left: 18px;
}

.heading-eyebrow {
    font-size: 10px;
    font-weight: 800;

    color: #1585ed;
    letter-spacing: 2px;
}

.heading-text h2 {
    font-size: 31px;
    font-weight: 800;

    color: #173656;

    margin: 4px 0;
}

.heading-text p {
    color: #7188a2;
    font-size: 14px;
    margin: 0;
}

.back-button {
    margin-left: auto;

    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 12px 18px;

    color: #0878e5;
    text-decoration: none;

    background: #f1f8ff;
    border: 1px solid #c5e2ff;

    border-radius: 12px;

    font-weight: 600;
    transition: .2s;
}

.back-button:hover {
    background: #dcefff;
    color: #075bb7;
}

.back-button span {
    font-size: 20px;
}


/* =========================================
   FORM CARD
========================================= */

.enrollment-card {
    background: #ffffff;

    border: 1px solid #deebf8;
    border-radius: 24px;

    box-shadow: 0 20px 45px rgba(54, 111, 166, .13);

    overflow: hidden;
}

.form-section {
    padding: 32px;
    background: white;
}

.form-group {
    padding: 20px;

    background: linear-gradient(135deg, #f5faff, #edf6ff);

    border: 1px solid #e7f1fc;
    border-radius: 17px;

    margin-bottom: 22px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-group label {
    display: flex;
    align-items: center;
    gap: 12px;

    color: #173657;

    font-size: 16px;
    font-weight: 700;

    margin-bottom: 13px;
}

.field-icon {
    width: 35px;
    height: 35px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    background: #dcefff;
    color: #087fea;

    border-radius: 10px;

    font-size: 19px;
}

.enrollment-select {
    width: 100%;
    height: 58px;

    padding: 0 17px;

    border: 1px solid #cddff2;
    border-radius: 12px;

    background: white;

    color: #244468;
    font-size: 15px;

    outline: none;
    transition: .25s;
}

.enrollment-select:hover {
    border-color: #90c9ff;
}

.enrollment-select:focus {
    border-color: #1486ef;

    box-shadow: 0 0 0 4px rgba(20, 134, 239, .12);
}

.enrollment-select.is-invalid {
    border-color: #dc3545;
}

.field-hint {
    display: flex;
    align-items: center;
    gap: 8px;

    color: #7189a4;

    font-size: 12px;

    margin-top: 12px;
}

.field-hint span {
    color: #4d92d9;
    font-size: 15px;
}

.form-error {
    color: #dc3545;
    font-size: 13px;
    margin-top: 8px;
}


/* =========================================
   BUTTON FOOTER
========================================= */

.enrollment-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 12px;

    padding: 22px 28px;

    background: linear-gradient(135deg, #f5faff, #eaf4ff);

    border-top: 1px solid #dfedfa;
}

.btn-cancel,
.btn-save {
    min-height: 52px;

    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;

    padding: 0 22px;

    border-radius: 13px;

    font-size: 14px;
    font-weight: 700;

    text-decoration: none;
    transition: all .25s;
}

.btn-cancel {
    background: white;

    border: 1px solid #cbdff2;
    color: #607d9c;
}

.btn-cancel:hover {
    background: #edf6ff;
    color: #2169ad;

    transform: translateY(-2px);
}

.btn-save {
    border: none;

    color: white;

    background: linear-gradient(135deg, #168bfa, #055fd1);

    box-shadow: 0 8px 18px rgba(9, 106, 218, .22);

    cursor: pointer;
}

.btn-save:hover {
    background: linear-gradient(135deg, #0879e9, #034fb6);

    transform: translateY(-2px);

    box-shadow: 0 12px 24px rgba(9, 106, 218, .30);
}

.save-icon {
    font-size: 19px;
}

.save-arrow {
    font-size: 20px;
}


/* =========================================
   FOOTER
========================================= */

.enrollment-footer-text {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;

    gap: 12px;

    color: #7189a5;

    font-size: 13px;

    margin-top: 30px;
}

.footer-divider {
    color: #a4cfff;
}

.footer-heart {
    color: #1686ef;
    font-size: 18px;
}


/* =========================================
   RESPONSIVE TABLET
========================================= */

@media (max-width: 1100px) {

    .enrollment-wrapper {
        grid-template-columns: 1fr;
        max-width: 850px;
    }

    .enrollment-hero {
        min-height: auto;
        padding: 25px 10px;
    }

    .learning-illustration {
        max-width: 400px;
    }

    .enrollment-hero h1 {
        font-size: 38px;
    }

}


/* =========================================
   RESPONSIVE MOBILE
========================================= */

@media (max-width: 600px) {

    .enrollment-page {
        padding: 22px 12px;
    }

    .enrollment-heading {
        flex-wrap: wrap;
        gap: 12px;
    }

    .heading-icon {
        width: 58px;
        height: 58px;
        border-radius: 17px;
    }

    .heading-icon span {
        font-size: 27px;
    }

    .heading-text {
        padding-left: 12px;
    }

    .heading-text h2 {
        font-size: 23px;
    }

    .heading-text p {
        font-size: 12px;
    }

    .back-button {
        margin-left: 0;
        padding: 9px 13px;
    }

    .form-section {
        padding: 17px;
    }

    .form-group {
        padding: 15px;
    }

    .enrollment-select {
        height: 53px;
        font-size: 14px;
    }

    .enrollment-footer {
        flex-direction: column-reverse;
        padding: 18px;
    }

    .btn-cancel,
    .btn-save {
        width: 100%;
    }

    .enrollment-footer-text {
        font-size: 11px;
        gap: 7px;
    }

    .learning-illustration {
        transform: scale(.9);
        transform-origin: left center;
    }

}

</style>

@endsection
