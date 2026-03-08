

{{--
* v_create_number_admin
* create number admin
* @Author 64160267 Kanokpol promtha
* @Create Date 27-11-2023
--}}

@extends('layout.v_layout_admin_department')
@section('create-menu_admin','list active')

@section('admin_header')
    สร้างเลขหนังสือ
    @if (Session::has('success'))
        <script>
            swal("Message", "{{ Session::get('success') }}", 'success', {
                title: "เข้าสู่ระบบสำเร็จ",
                icon: "success",
                buttons: false,
                closeOnClickOutside: true,
                timer: 2000,
            });
        </script>
    @elseif(Session::has('success_book'))
    <script>
        swal("Message", "{{ Session::get('success_book') }}", 'success_book', {
            title: "สร้างเลขสำเร็จ",
            icon: "success",
            buttons: false,
            closeOnClickOutside: true,
            timer: 2000,
        });
    </script>
    @endif
@endsection

@section('admin_subheader')
    เลือกรูปแบบหนังสือที่ต้องการสร้างเลข
@endsection

@section('admin_content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<link rel="stylesheet" href="\css\create_book_in.css">
<link rel="stylesheet" href="\css\create_book_outside.css">
<link rel="stylesheet" href="\css\create_addmit_book.css">

    <div class="card-menu">

        {{-- card menu start --}}
        <div class="card" onclick="open_popup_1()">
            <div class="icon"><i class='bx bx-book-alt'></i></div>
            <div class="type">หนังสือภายในบริษัท</div>
        </div>

        <div class="card" onclick="open_popup_2()">
            <div class="icon"><i class='bx bx-book-alt'></i></div>
            <div class="type">หนังสือส่งนอกบริษัท</div>
        </div>

        <div class="card" onclick="open_popup_3()">
            <div class="icon"><i class='bx bx-book-alt'></i></div>
            <div class="type">สร้างเลขหนังสือรับเข้า</div>
        </div>
    </div>
    {{-- card menu end --}}


    <link rel="stylesheet" href="\css\create_book_in.css">

    <!-- The overlay dmit-book start -->
    <div id="admit-book" class="overlay">
        <!-- Popup form -->
        <div class="popup-form">

{{--
* v_create_number
* do from Create book number
* @Author 64160159 chaiyapat boonseng
* @Create Date 21-10-2566
--}}

{{--
* v_create_number
* from create_addmit_book
* @Edit 64160267 kanokpol promtha
* @Create Date 23-10-2566
--}}



            {{-- start_header_and_underline --}}
            <div class="create-header">
                <h1>สร้างเลขหนังสือรับเข้า</h1>
                <span class="close-button" onclick="closePopup()">&#10006;</span>
            </div>

            <hr>
            {{-- end_header_and_underline --}}

            {{-- form_create_number_start --}}
            <form action="{{ route('add_get_book_admin') }}" method="post" class="book-get" onsubmit="return validate_form_admit_book()">
                @csrf

                {{-- start_row1 --}}
                <div class="row1">

                    {{-- grid1_1fr --}}
                    <div class="input-book-name">
                        ชื่อหนังสือ<span class="span-varidate">*</span><br>
                        <input oninput="validate_book_admit_name()" placeholder="กรุณาระบุชื่อหนังสือ" type="text" id="book-admit-name" name="book_name" />
                        <p id="book-admit-name-error"></p>
                    </div>

                    {{-- grid2_2fr --}}
                    <div class="input-company-name">
                        ชื่อบริษัท<span class="span-varidate">*</span><br>
                        <input oninput="validate_book_admit_company()" placeholder="กรุณาระบุชื่อบริษัท" type="text" id="company-admit-name" name="company_name" />
                        <p id="book-admit-company-error"></p>
                    </div>

                    {{-- grid3_1fr --}}
                    <div class="input-old-numnber-book">
                        เลขหนังสือเดิม<span class="span-varidate">*</span><br>
                        <input oninput="validate_book_old()" placeholder="กรุณาระบุเลขหนังสือเดิม" type="text" id="old-numnber" name="old_numnber_book" />
                        <p id="book-old-error"></p>
                    </div>

                </div>
                {{-- end_row1 --}}



                {{-- start_row2 --}}
                <div class="row2">

                    {{-- grid1_2fr --}}
                    <div class="input-project-name">
                        ชื่อโครงการ<span class="span-varidate">*</span><br>
                        <select name="project" id="admit-project" class="select-option" onchange="validate_book_admit_project()">
                            <option value="" >กรุณาเลือกโครงการ</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->project_id }}">{{ $project->project_name }}</option>
                            @endforeach
                        </select>
                        <p id="book-admit-project-error"></p>
                    </div>

                    {{-- grid2_1fr --}}
                    <div class="input-project-coordinator-name">
                         {{-- stat class span-varidate --}}
                    <label for="owner">ผู้รับผิดชอบ</label><br>
                    {{-- end class span-varidate --}}

                    <input disabled type="text" value="{{ Session::get('selected_user_firstname') }}" id="name-own" name="name-own"
                    class="own-name">
                <input type="text" value="{{ Session::get('selected_user_id') }}" id="selected_user_id"
                    name="selected_user_id" class="user_id" hidden>
                    </div>

                    {{-- grid3_1fr --}}

                </div>
                {{-- end_row2 --}}



                {{-- start_row3 --}}
                <div class="row3">

                    {{-- grid1_2fr --}}
                    <div class="input-department-name">
                        ชื่อแผนก<span class="span-varidate">*</span><br>
                        <select name="department" id="admit-department" class="select-option" onchange="validate_book_admit_department()">
                            <option value="">กรุณาเลือกแผนก</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->department_id }}">{{ $department->department_name }}</option>
                            @endforeach
                        </select>
                        <p id="book-admit-department-error"></p>
                    </div>

                    {{-- grid2_1fr --}}
                    <div class="date-select-name">
                        วันที่สร้างเลขหนังสือ<span class="span-varidate">*</span><br>
                        <input oninput="validate_book_admit_company()" type="date" id="book-admit-date" name="book-date"
                        class="date-book" min="<?php echo date('Y-m-d', strtotime('-1 day')); ?>" max="<?php echo date('Y-m-d'); ?>"/>
                        <p id="book-admit-date-error"></p>
                    </div>

                    {{-- grid3_1fr --}}
                     {{-- stat class item-file --}}
                <div class="item-file">
                    <label for = "file-in">ไฟล์หนังสือ</label><br>
                    {{-- stat class custom-file-container --}}
                    <label for="file-id" class="custom-file-container">
                        {{-- stat class file-icon --}}
                        <img src="\img\file-icon.png" alt="File" class="file-icon">
                        <span id="file-name" class="file-name">ไม่ได้เลือกไฟล์</span>
                        {{-- end class file-icon --}}
                    </label>
                    <input id="file-id" name="file-book" type="file" class="file-input" onchange="displayFileName(this)">
                    {{-- end class custom-file-container --}}

                    <script>
                        function displayFileName(input) {
                            const fileNameSpan = document.getElementById('file-name');
                            const files = input.files;

                            if (files.length > 0) {
                                fileNameSpan.innerText = files[0].name;
                            } else {
                                fileNameSpan.innerText = 'ไม่ได้เลือกไฟล์';
                            }
                        }
                    </script>

                </div>
                {{-- end class item-file --}}

                </div>
                {{-- end_row3 --}}



                {{-- start_row4 --}}
                <div class="row4">

                    {{-- grid1_1fr --}}
                    <div class="input-note">
                        หมายเหตุ <br />
                        <textarea id="input_note" name="input_note" rows="4" cols="50"></textarea>
                    </div>

                </div>
                {{-- end_row4 --}}



                {{-- start_row5 --}}
                <div class="row5">
                    {{-- grid1_1fr --}}
                    <button type="submit" id="book-btn" name="book-btn" class="btn-book">
                        {{-- end class btn-book --}}
                        สร้างเลขหนังสือ
                    </button>
                </div>
                {{-- end_row5 --}}



            </form>
            {{-- form_create_number_end --}}

        </div>
    </div>
    <!-- The overlay dmit-book end -->




{{--
* v_create_number
* create book number for in company
* @Author 64160277 Netchanok Kiatphaibun
* @Create Date 21-10-2566
--}}

{{--
* v_create_number
* create book number for in company
* @Edit 64160267 kanokpol promtha
* @Create Date 23-10-2566
--}}
<!-- The overlay book-in start -->
<div id="book-in" class="overlay">
    <!-- Popup form -->
    <div class="popup-form">
        {{-- header start --}}
        <div class="create-header">
            <h1>สร้างเลขหนังสือภายในบริษัท</h1>
            <span class="close-button" onclick="closePopup()">&#10006;</span>
        </div>
        {{-- header end --}}

        <hr>

        {{-- stat class contrianer-form --}}
        <form action="{{ route('add_in_book_admin') }}" method="post" class="book-in" onsubmit="return validate_form_book()">
            @csrf

            <div class="book-in-row1">
                {{-- stat class item-book-name --}}
                <div class="item-book-name">

                    {{-- stat class span-varidate --}}
                    <label for="book">ชื่อหนังสือ<span class="span-varidate">*</span></label><br>
                    {{-- end class span-varidate --}}

                    <input placeholder="กรุณาระบุชื่อหนังสือ" oninput="validate_book_name()" type="text" id="book_name" name="book_name" class="name-book">
                    <p id="book-name-error"></p>
                </div>
                {{-- end class item-book-name --}}

                {{-- stat class item-project --}}
                <div class="item-project">

                    {{-- stat class span-varidate --}}
                    <label for="project">ชื่อโครงการ<span class="span-varidate">*</span></label><br>
                    {{-- end class span-varidate --}}

                    {{-- stat class select-option --}}
                    <select name="project" id="project-id" class="select-option" onchange="validate_book_project()">
                        <option value="">กรุณาเลือกโครงการ</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->project_id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                    <p id="book-project-error"></p>
                    {{-- end class select-option --}}

                </div>
                {{-- end class item-project --}}
            </div>

            <div class="book-in-row2">
                {{-- stat class item-department --}}
                <div class="item-department">

                    {{-- stat class span-varidate --}}
                    <label for="department">ชื่อแผนก<span class="span-varidate">*</span></label><br>
                    {{-- end class span-varidate --}}

                    {{-- stat class select-option --}}
                    <select name="department" id="department-id" class="select-option" onchange="validate_book_department()">
                        <option value="">กรุณาเลือกแผนก</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->department_id }}">{{ $department->department_name }}</option>
                        @endforeach
                    </select>
                    <p id="book-department-error"></p>
                    {{-- end class select-option --}}

                </div>
                {{-- end class item-department --}}

                {{-- stat class item-owner --}}
                <div class="item-owner">

                    {{-- stat class span-varidate --}}
                    <label for="owner">ผู้รับผิดชอบ</label><br>
                    {{-- end class span-varidate --}}

                    <input disabled type="text" value="{{ Session::get('selected_user_firstname') }}" id="name-own-id" name="name-own"class="own-name">
                    <input type="text" value="{{ Session::get('selected_user_id') }}" id="selected_user_id"name="selected_user_id" class="user_id" hidden>
                <p id="book-user-error"></p>
                </div>
                {{-- end class item-owner --}}


                {{-- stat class item-date --}}
                <div class="item-date">

                    {{-- stat class span-varidate --}}
                    <label for="date" class="date_select_name">วันที่ของหนังสือ<span
                            class="span-varidate">*</span><br></label>
                    {{-- end class span-varidate --}}

                    <input onchange="validate_book_date()" type="date" id="book-date-id" name="book-date"
                    class="date-book" min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" />
                <p id="book-date-error"></p>

                </div>
                {{-- end class item-date --}}
            </div>


            <div class="book-in-row3">
                {{-- stat class item-file --}}
                <div class="item-file">
                    <label for = "file-in">ไฟล์หนังสือ</label><br>
                    {{-- stat class custom-file-container --}}
                    <label for="custom-file" class="custom-file-container">
                        {{-- stat class file-icon --}}
                        <img src="\img\file-icon.png" alt="File" class="file-icon">
                        {{-- end class file-icon --}}
                        <div class="file-message">ไม่สามารถเพิ่มไฟล์หนังสือได้</div>
                    </label>
                    <input id="custom-file" name="file-book" type="file" class="file-input" hidden>
                    {{-- end class custom-file-container --}}


                </div>
                {{-- end class item-file --}}

                {{-- stat class item-remark-box --}}
            <div class="item-remark-box">
                <label for="remark-out">หมายเหตุ</label><br>
                {{-- stat class remark-book --}}
                <textarea id="book-remark" name="book-remark" rows="4" cols="50" class="remark-book"></textarea>
                {{-- end class remark-book --}}
            </div>
            {{-- end class item-remark-box --}}
            </div>

            {{-- stat class item-submit --}}
            <div class="item-submit">

                {{-- stat class button --}}
                <input type="submit" value="สร้างเลขหนังสือ" class="button-submit">
                {{-- end class button --}}

            </div>
            {{-- end class item-submit --}}


        </form>

    </div>
</div>
<!-- The overlay book-in end -->
{{--
* v_create_number
* from create_book_outside
* @Author 64160292 Suriya Rongsoongnern
* @Create Date 21-10-2566
--}}

    {{--
* v_create_number
* from create_book_outside
* @Edit 64160266 Kakuson Sriphirom
* @Create Date 24-10-2566
--}}
    <!-- The overlay book-out start -->
<div id="book-out" class="overlay">
    <!-- Popup form -->
    <div class="popup-form">
        {{-- header start --}}
        <div class="create-header">
            <h1>สร้างเลขหนังสือส่งออกนอกบริษัท</h1>
            <span class="close-button" onclick="closePopup()">&#10006;</span>
        </div>
        {{-- header end --}}

        <hr>

        {{-- stat class contrianer-form --}}
        <form action="{{ route('add_out_book_admin') }}" method="post" class="book-out" onsubmit="return validate_form_book_out()">
            @csrf
            {{-- ------------------------------------------------------------------- code here --------------------------------------------------------- --}}
            {{-- stat class book-out-row1 --}}
            <div class="book-out-row1">
                {{-- stat class item-name-box --}}
                <div class="item-name-box">
                    {{-- stat class span-varidate --}}
                    <label for="book-out">ชื่อหนังสือ<span class="span-varidate">*</span></label><br>
                    {{-- end class span-varidate --}}
                    {{-- stat class name-book --}}
                    <input placeholder="กรุณาระบุชื่อหนังสือ" oninput="validate_book_out_name()" type="text" id="book-out-name-id" name="book_name" class="name-book">
                    <p id="book-out-name-error"></p>
                    {{-- end class name-book --}}
                </div>
                {{-- end class item-book-name --}}
                {{-- Debugging session data --}}
                {{-- dd(session()->all()) --}}
                {{-- stat class item-own-box --}}
                <div class="item-own-box">
                    {{-- stat class span-varidate --}}
                    <label for="owner">ผู้รับผิดชอบ</label><br>
                    {{-- end class span-varidate --}}
                    {{-- stat class own_name --}}
                    <input disabled type="text" value="{{ Session::get('selected_user_firstname') }}" id="name-own" name="name-own"
                        class="own-name">
                    <input type="text" value="{{ Session::get('selected_user_id') }}" id="selected_user_id"
                        name="selected_user_id" class="user_id" hidden>
                    {{-- end class own_name --}}
                </div>
                {{-- end class item-own-box --}}
                {{-- stat class item-date-box --}}
                <div class="item-date-box">
                    {{-- stat class span-varidate --}}
                    <label for="date-out">วันที่ของหนังสือ<span class="span-varidate">*</span></label><br>
                    {{-- end class span-varidate --}}
                    {{-- stat class date_book --}}
                    <input onchange="validate_book_out_date()" type="date" id="book-out-date" name="book-date"
                        class="date-book" min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"/>
                        <p id="book-out-date-error"></p>
                    {{-- end class date_book --}}
                </div>
                {{-- end class item-date-box --}}
            </div>
            {{-- end class book-out-row1 --}}
            {{-- stat class book-out-row2 --}}
            <div class="book-out-row2">
                <div class="row2-right">
                    {{-- stat class item-company-box --}}
                    <div class="item-company-box">
                        <label for="company_out">ชื่อบริษัท<span class="span-varidate">*</span></label><br>
                        {{-- stat class company_name --}}
                        <input oninput="validate_book_company()" type="text" id="name-company-id" name="name-company" class="company-name"
                            placeholder="กรุณาระบุชื่อบริษัท">
                            <p id="book-company-error"></p>
                        {{-- end class company_name --}}
                    </div>
                    {{-- end class item-company-box --}}
                    {{-- stat class item-file-box --}}
                    <div class="item-file-out">
                        <label for="file-out">ไฟล์หนังสือ</label><br>
                        {{-- stat class custom-file-container --}}
                        <label for="custom-file" class="custom-file-container">
                            {{-- stat class file-icon --}}
                            <img src="\img\file-icon.png" alt="File" class="file-icon">
                            {{-- end class file-icon --}}
                            <div class="file-message">ไม่สามารถเพิ่มไฟล์หนังสือได้</div>
                        </label>
                        <input id="custom-file" name="file-book" type="file" class="file-input" hidden>
                        {{-- end class custom-file-container --}}
                    </div>
                    {{-- end class item-file-box --}}
                </div>
                {{-- stat class item-remark-box --}}
                <div class="item-remark-box">
                    <label for="remark-out">หมายเหตุ</label><br>
                    {{-- stat class remark-book --}}
                    <textarea id="book-remark" name="book-remark" rows="4" cols="50" class="remark-book"></textarea>
                    {{-- end class remark-book --}}
                </div>
                {{-- end class item-remark-box --}}
            </div>
            {{-- end class book-out-row2 --}}
            <div class="book-out-row4">
                {{-- stat class btn-out-book --}}
                <div class="btn-out-book">
                    {{-- stat class btn-book --}}
                    <button type="submit" id="book-btn" name="book-btn" class="btn-book">
                        {{-- end class btn-book --}}
                        สร้างเลขหนังสือ
                    </button>
                </div>
                {{-- end class btn-out-book --}}
            </div>
            {{-- end class book-out-row4 --}}
            {{-- ------------------------------------------------------------------- code here --------------------------------------------------------- --}}
        </form>
    </div>
</div>
<!-- The overlay book-out end -->

 {{-- stat script can't click --}}
 <script>
    const fileInput = document.getElementById("custom-file");
    fileInput.addEventListener("click", function(event) {
        event.preventDefault(); // Prevent the click event
    });
</script>
{{-- end script can't click --}}


    <script type="text/javascript" src="{{ URL::asset('js/popup.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/validate_book.js') }}"></script>

@endsection
