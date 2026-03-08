{{--
* v_insert_user
* insert user
* @Author 64160295 Dechathon Prajit
* @Create Date 7-10-2023
--}}

@extends('layout.v_layout_it_department')
@section('insert-user-menu', 'list active')

{{--
* v_insert_user
* Header name & form insert user
* @Edit 64160267 Kanokpol Promtha
* @Create Date 8-10-2023
--}}

{{--
* v_insert_user
* make name value and link database for add users
* @Edit 64160266 Kakuson Sriphirom
* @Create Date 10-10-2023
--}}

{{--
* v_insert_user
* validate form and popup
* @Edit 64160276 Terapat Suebplai
* @Create Date 23-10-2023
--}}

@section('it_header')
    เพิ่มผู้ใช้งาน
@endsection

@section('it_content')

<script type="text/javascript" src="{{ URL::asset('js/alert_popup.js') }}"></script>
{{-- insert_error --}}
@if (Session::has('insert_error'))
    <script>
        showErrorAlert("{{ Session::get('insert_error') }}", "ข้อมูลซ้ำในระบบ");
    </script>
@endif

    {{-- add-users-box start --}}
    <div class="add-users-box">

        {{-- form start --}}
        <form method="POST" action="{{ route('create_user') }}" name="add_user">
            @csrf
            {{-- input-form start --}}
            <div class="input-form">

                {{-- form-left start --}}
                <div class="form-left">
                    {{-- progress-bar start --}}
                    <div class="progress-bar">

                        <div class="step-base">
                            <div class="step" id="step-id">
                                <div class="circle">
                                    <b></b>
                                    <b></b>
                                    <div class="shadow"></div>
                                </div>
                                <br>

                                <div class="circle">
                                    <b></b>
                                    <b></b>
                                    <div class="shadow"></div>
                                </div>
                                <br>

                                <div class="circle">
                                    <b></b>
                                    <b></b>
                                    <div class="shadow"></div>
                                </div>
                                <br>

                                <div class="circle">
                                    <div class="shadow"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                    {{-- progress-bar end --}}
                </div>
                {{-- form-left end --}}

                {{-- form-right start --}}
                <div class="form-right">
                    <div class="line-1">
                        {{-- name start --}}
                        <div class="name">
                            <label><span>ชื่อ</span><br>
                                <input id="name-id" type="text" name="first_name" placeholder="โปรดใส่ข้อมูล" onkeyup="validate_name()" ></label>
                                <p id="name-error"></p>
                        </div>
                        {{-- name end --}}

                        {{-- surname start --}}
                        <div class="surname">
                            <label><span>นามสกุล</span><br>
                                <input id="surname-id" type="text" name="last_name" placeholder="โปรดใส่ข้อมูล" onkeyup="validate_surname()"></label>
                                <p id="surname-error"></p>
                        </div>
                        {{-- surname end --}}
                    </div>

                    <div class="line-2">
                        {{-- tel-number start --}}
                        <div class="tel-number">
                            <label><span>เบอร์โทรศัพท์</span><br>
                                <input id="tel-id" type="tel" name="phone"placeholder="โปรดใส่ข้อมูล" onkeyup="validate_phone()"></label>
                                <p id="phone-error"></p>
                        </div>
                        {{-- tel-number end --}}

                        {{-- email start --}}
                        <div class="email">
                            <label><span>อีเมล</span><br>
                                <input id="email-id" type="email" name="email" placeholder="โปรดใส่ข้อมูล" onkeyup="validate_email()"></label>
                                <p id="email-error"></p>
                        </div>
                        {{-- email end --}}
                    </div>

                    <div class="line-3">
                        {{-- username start --}}
                        <div class="username">
                            <label><span>ชื่อผู้ใช้งาน</span><br>
                                <input id="username-id" type="text" name="user_name" placeholder="โปรดใส่ข้อมูล" onkeyup="validate_user()"></label>
                                <p id="user-error"></p>
                        </div>
                        {{-- username end --}}

                        {{-- type start --}}
                        <div class="type">
                            <label><span>ตำแหน่ง</span><br>
                                {{-- dropdown-type start --}}
                                <select id="type-id" name="type" onchange="validate_type()"> <!-- Updated to 'type' -->
                                    <option value="">โปรดเลือกตำแหน่ง</option>
                                    <option value="1" {{ old('type') == '1' ? 'selected' : '' }}>ฝ่ายธุรการ</option>
                                    <option value="2" {{ old('type') == '2' ? 'selected' : '' }}>ฝ่ายไอที</option>
                                    <option value="3" {{ old('type') == '3' ? 'selected' : '' }}>ผู้จัดการโครงการ</option>
                                    <option value="4" {{ old('type') == '4' ? 'selected' : '' }}>ผู้อำนวยการโครงการ</option>
                                </select>
                                <p id="type-error"></p>
                                {{-- dropdown-type end --}}
                            </label>
                        </div>
                        {{-- type end --}}

                    </div>

                    <div class="line-4">
                        {{-- password start --}}
                        <div class="password">
                            <label><span>รหัสผ่าน</span><br>
                                <input id="password-id" type="text" name="user_pass" placeholder="โปรดใส่ข้อมูล" onkeyup="validate_pass()"></label>
                                <p id="pass-error"></p>
                        </div>
                        {{-- password end --}}
                    </div>
                </div>
                {{-- form-right end --}}

            </div>

            {{-- summit start --}}
            <div class="bottom">
                <button type="submit" onclick="return validate_form()" ><i class='bx bx-archive-in'></i><span>เพิ่มผู้ใช้</span></button>
            </div>
            {{-- summit end --}}

        </form>
        {{-- form end --}}
        @if (Session::has('success'))
    <script>
    swal({
        title: "Success",
        text: " ",
        // text: "{{ Session::get('suc_it') }}",
        icon: "success",
        buttons: false,
        closeOnClickOutside: true,
        timer: 2000,
    });
    </script>
@endif
    </div>
    {{-- add-users-box end --}}

    <script type="text/javascript" src="{{ URL::asset('js/validate_insert.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/progress_bar.js') }}"></script>

@endsection
