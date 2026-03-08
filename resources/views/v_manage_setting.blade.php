{{--
* v_manage_setting
* manage setting
* @Author 64160267 Kanokpol promtha
* @Create Date 27-11-2023
--}}

@extends('layout.v_layout_admin_department')
@section('manage-setting', 'list active')
@section('admin_header')
    การจัดการและการตั้งค่า
@endsection
@section('admin_subheader')
    เลือกรูปแบบหนังสือที่ต้องการสร้างเลข
@endsection

@section('admin_content')

<script type="text/javascript" src="{{ URL::asset('js/alert_popup.js') }}"></script>

{{-- Insert success --}}
@if (Session::has('insert_success'))
        <script>
            showAlert("{{ Session::get('insert_success') }}", "เพิ่มข้อมูลสำเร็จ");
        </script>
@endif
{{-- Edit success --}}
@if (Session::has('edit_success'))
        <script>
            showAlert("{{ Session::get('edit_success') }}", "แก้ไขข้อมูลสำเร็จ");
        </script>
@endif

    {{--
* view form
* view form in data table
* @Author 64160267 kanokpol promtha
* @Create Date 20-10-2023
--}}

    {{-- main css page --}}
    <link rel="stylesheet" href="\css\manage_setting.css">

    <link rel="stylesheet" href="\css\manage_user.css">

    <script type="text/javascript" src="{{ URL::asset('js/alert_popup.js') }}"></script>

{{-- Insert success --}}
@if (Session::has('insert_success'))
        <script>
            showAlert("{{ Session::get('insert_success') }}", "เพิ่มข้อมูลสำเร็จ");
        </script>
@endif
{{-- Edit success --}}
@if (Session::has('edit_success'))
        <script>
            showAlert("{{ Session::get('edit_success') }}", "แก้ไขข้อมูลสำเร็จ");
        </script>
@endif

@if (Session::has('update_error'))
    <script>
        showErrorAlert("{{ Session::get('update_error') }}", "ข้อมูลซ้ำในระบบ");
    </script>
@endif

    {{-- manage-forms-site start --}}
    <div class="manage-users-box">

        <div class="select-setting">
            <select id="type-id" name="type" size="1" onchange="redirectToRoute()">
                <option value="{{ route('manage_setting') }}">จัดการรูปแบบเลขหนังสือ</option>
                <option value="{{ route('manage_project_name') }}">จัดการชื่อโครงการ</option>
                <option value="{{ route('manage_department_name') }}">จัดการชื่อแผนก</option>
            </select>

            <script>
                function redirectToRoute() {
                    // Get the selected value of the dropdown
                    var selectedValue = document.getElementById("type-id").value;

                    // Redirect to the selected route
                    window.location.href = selectedValue;
                }
            </script>
            <div class="add-format" onclick="insert_format()">
                เพิ่ม
            </div>
        </div>

        {{-- data table start --}}
        <table id="user-table" class="display" style="width:100%">
            {{-- head table start --}}
            <thead>
                <tr>
                    <th>ลำดับ</th> <!-- Add the new column for row numbers -->
                    <th>รูปแบบเลขหนังสือ</th>
                    <th>ปีที่เริ่มใช้</th>
                    <th>ประเภทหนังสือ</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            {{-- head table end --}}

            {{-- body table start --}}
            <tbody>

                @php
                    $rowNumber = 1; // Initialize a row number counter
                @endphp

                {{-- loop data table start --}}
                @foreach ($forms as $form)
                    {{-- list data start --}}
                    <tr>
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        <td>{{ $rowNumber }}</td> <!-- Display the row number -->

                        {{-- show format number table start --}}
                        @if ($form->form_pattern == 1)
                            <td>
                                @if ($form->form_year == 'yy')
                                    {{ $form->form_prefix }}{{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}{{ $form->form_suffix }}{{ substr($form->form_year_start + 543, -2) }}
                                @else
                                    {{ $form->form_prefix }}{{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}{{ $form->form_suffix }}{{ intval($form->form_year_start) + 543 }}
                                @endif
                            </td>
                        @elseif ($form->form_pattern == 2)
                            <td>
                                @if ($form->form_year == 'yy')
                                    {{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}{{ $form->form_suffix }}{{ $form->form_prefix }}{{ substr($form->form_year_start + 543, -2) }}
                                @else
                                    {{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}{{ $form->form_suffix }}{{ $form->form_prefix }}{{ intval($form->form_year_start) + 543 }}
                                @endif
                            </td>
                        @elseif ($form->form_pattern == 3)
                            <td>
                                @if ($form->form_year == 'yy')
                                    {{ $form->form_suffix }}{{ substr($form->form_year_start + 543, -2) }}{{ $form->form_prefix }}{{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}
                                @else
                                    {{ $form->form_suffix }}{{ intval($form->form_year_start) + 543 }}{{ $form->form_prefix }}{{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}
                                @endif
                            </td>
                        @elseif ($form->form_pattern == 4)
                            <td>
                                @if ($form->form_year == 'yy')
                                    {{ substr($form->form_year_start + 543, -2) }}{{ $form->form_prefix }}{{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}{{ $form->form_suffix }}
                                @else
                                    {{ intval($form->form_year_start) + 543 }}{{ $form->form_prefix }}{{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}{{ $form->form_suffix }}
                                @endif
                            </td>
                        @elseif ($form->form_pattern == 5)
                            <td>
                                @if ($form->form_year == 'yy')
                                    {{ $form->form_suffix }}{{ $form->form_prefix }}{{ substr($form->form_year_start + 543, -2) }}{{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}
                                @else
                                    {{ $form->form_suffix }}{{ $form->form_prefix }}{{ intval($form->form_year_start) + 543 }}{{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}
                                @endif
                            </td>
                        @elseif ($form->form_pattern == 6)
                            <td>
                                @if ($form->form_year == 'yy')
                                    {{ substr($form->form_year_start + 543, -2) }}{{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}{{ $form->form_prefix }}{{ $form->form_suffix }}
                                @else
                                    {{ intval($form->form_year_start) + 543 }}{{ str_pad('1', intval($form->form_zero_code), '0', STR_PAD_LEFT) }}{{ $form->form_prefix }}{{ $form->form_suffix }}
                                @endif
                            </td>
                        @endif
                        {{-- show format number table end --}}


                        <td>{{ $form->form_year_start + 543 }}</td>

                        @if ($form->form_type == 1)
                            <td>ภายในบริษัท</td>
                        @elseif ($form->form_type == 2)
                            <td>รับเข้าบริษัท</td>
                        @elseif ($form->form_type == 3)
                            <td>ส่งนอกบริษัท</td>
                        @endif

                        <td>
                            <div id="edit"
                                onclick="edit_format(
                                '{{ $form->form_id }}',
                                '{{ $form->form_prefix }}',
                                '{{ $form->form_zero_code }}',
                                '{{ $form->form_suffix }}',
                                '{{ $form->form_pattern }}',
                                '{{ $form->form_type }}',
                                '{{ $form->form_year }}',
                                '{{ $form->form_year_start }}')">
                                <i class='bx bxs-edit'@if ($form->form_year_start == now()->year) disabled style="color: #C0C0C0; border: 1px solid #C0C0C0; pointer-events: none;" @endif></i>
                            </div>
                        </td>

                            <script>
                                function edit_format(form_id, form_prefix, form_zero_code, form_suffix, form_pattern, form_type, form_year,
                                    form_year_start) {

                                    if (form_year_start == '{{ date('Y') }}') {
                                    console.log('Form cannot be edited for the current year.');
                                    return;
                                    }

                                    console.log('Sending id:', form_id);

                                    $.ajax({
                                        type: 'POST',
                                        url: '/set_selected_form',
                                        data: {
                                            form_id: form_id,
                                            form_prefix: form_prefix,
                                            form_zero_code: form_zero_code,
                                            form_suffix: form_suffix,
                                            form_pattern: form_pattern,
                                            form_type: form_type,
                                            form_year: form_year,
                                            form_year_start: form_year_start,
                                        },
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        },
                                        success: function(data) {
                                            // Handle the response from the server, if needed
                                            console.log(data);
                                            form_id = data.form_id;

                                            document.getElementById("edit-format").style.display = "block";

                                            document.getElementById("prefix-edit-id").value = form_prefix;
                                            document.getElementById("zerocode-edit-id").value = form_zero_code;
                                            document.getElementById("suffix-edit-id").value = form_suffix;
                                            document.getElementById("pattern-edit-id").value = form_pattern;
                                            document.getElementById("type-book-edit-id").value = form_type;
                                            document.getElementById("year-edit-id").value = form_year;
                                            document.getElementById("year-start-edit-id").value = form_year_start;
                                            document.getElementById("edit-format-form").action = '/form_update/' + form_id;
                                            updateSelect();
                                        },
                                        error: function(error) {
                                            console.error('Error:', error);
                                        }
                                    });
                                }
                            </script>

<td>
    <form action="{{ route('forms.delete', $form->form_id) }}" method="post"
        onsubmit="return confirmDelete(this);">
        @csrf
        @method('DELETE')
        <div id="del">
            <button type="submit" @if ($form->form_year_start == now()->year) disabled style="pointer-events: none;" @endif>
                <i class='bx bxs-message-square-x' @if ($form->form_year_start == now()->year) style="color: #C0C0C0; border: 1px solid #C0C0C0;" @endif></i>
            </button>
        </div>
    </form>
</td>
                    </tr>
                    {{-- list data end --}}

                    @php
                        $rowNumber++; // Increment the row number for the next row
                    @endphp
                @endforeach
                {{-- loop data table end --}}

            </tbody>
            {{-- body table start --}}
        </table>
        {{-- data table end --}}
    </div>


    <!---------------------------------------- this popup insert format ------------------------------>
    <div id="insert-format" class="overlay">
        <!-- Popup form -->
        <div class="popup-form">
            {{-- start_header_and_underline --}}
            <div class="popup-header">
                <h2>เพิ่มรูปแบบเลขหนังสือ</h2>
                <span class="close-button" onclick="close_insert_format()">&#10006;</span>
            </div>

            <hr>
            {{-- end_header_and_underline --}}

            {{-- form_create_number_start --}}
            <form method="POST" action="{{ route('create_form') }}" name="add_form" onsubmit="return validateForm()">
                @csrf
                <div class="content-form">
                    <div class="format-select">

                        <label> <span>ตัวอย่างรูปแบบเลขหนังสือ</span>
                            <select id="pattern-id" name="pattern" > <!-- Updated to 'type' -->
                                <option value="">โปรดเลือกรูปแบบเลขหนังสือ</option>
                                <option value="1" {{ old('pattern') == '1' ? 'selected' : '' }}>
                                    [ชุดของตัวอักษรส่วนหัว] [จำนวนหลักของเลข] [ชุดของตัวอักษรส่วนท้าย] [ปีที่เริ่มใช้]
                                </option>
                                <option value="2" {{ old('pattern') == '2' ? 'selected' : '' }}> [จำนวนหลักของเลข]
                                    [ชุดของตัวอักษรส่วนท้าย] [ชุดของตัวอักษรส่วนหัว] [ปีที่เริ่มใช้] </option>
                                <option value="3" {{ old('pattern') == '3' ? 'selected' : '' }}>
                                    [ชุดของตัวอักษรส่วนท้าย] [ปีที่เริ่มใช้] [ชุดของตัวอักษรส่วนหัว] [จำนวนหลักของเลข]
                                </option>
                                <option value="4" {{ old('pattern') == '4' ? 'selected' : '' }}> [ปีที่เริ่มใช้]
                                    [ชุดของตัวอักษรส่วนหัว] [จำนวนหลักของเลข] [ชุดของตัวอักษรส่วนท้าย] </option>
                                <option value="5" {{ old('pattern') == '5' ? 'selected' : '' }}>
                                    [ชุดของตัวอักษรส่วนท้าย] [จำนวนหลักของเลข] [ปีที่เริ่มใช้] [ชุดของตัวอักษรส่วนหัว]
                                </option>
                                <option value="6" {{ old('pattern') == '6' ? 'selected' : '' }}> [ปีที่เริ่มใช้]
                                    [จำนวนหลักของเลข] [ชุดของตัวอักษรส่วนหัว] [ชุดของตัวอักษรส่วนท้าย] </option>
                            </select></label>

                    </div>
                    <div class="format-input">
                        <div class="format-line-1">
                            <label><span>ชุดของตัวอักษรส่วนหัว (กรอกไม่เกิน 10 ตัว)</span><br>
                                <input id="prefix-id" type="text" name="prefix" maxlength="10"
                                    placeholder="โปรดใส่ข้อมูล" oninput="insertSelect()">
                                    <p id="prefix-error"></p></label>

                            <label> <span>จำนวนหลักของเลข (1 - 10)</span><br>
                                <select id="zerocode-id" name="zero_code" onchange="insertSelect()">
                                    <!-- Updated to 'type' -->
                                    <option value="">โปรดเลือกจำนวนหลักของเลข</option>
                                    @for ($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ old('zerocode') == $i ? 'selected' : '' }}>
                                            {{ $i }}</option>
                                    @endfor
                                </select>
                                <p id="zerocode-error"></p></label>

                        </div>

                        <div class="format-line-2">
                            <label><span>ชุดของตัวอักษรส่วนท้าย (กรอกไม่เกิน 10 ตัว)</span><br>
                                <input id="suffix-id" type="text" name="suffix" maxlength="10"
                                    placeholder="โปรดใส่ข้อมูล" oninput="insertSelect()">
                                    <p id="suffix-error"></p></label>


                            <label> <span>จำนวนหลักของปี (ปป / ปปปป)</span><br>
                                <select id="year-id" name="type_year" onchange="insertSelect()">
                                    <!-- Updated to 'type' -->
                                    <option value="">โปรดเลือกจำนวนหลักของปี</option>
                                    <option value="yy" {{ old('type_year') == 'yy' ? 'selected' : '' }}>ปป</option>
                                    <option value="yyyy" {{ old('type_year') == 'yyyy' ? 'selected' : '' }}>ปปปป</option>
                                </select>
                                <p id="year-error"></p>
                            </label>
                        </div>

                        <div class="format-line-3">

                            <label>
                                <span>ปีที่เริ่มใช้</span><br>
                                <select id="year-start-id" name="year_start" onchange="insertSelect()">
                                    <!-- Updated to 'type' -->
                                    <option value="">โปรดเลือกปีที่เริ่มใช้</option>

                                    @php
                                        $currentYear = date('Y');
                                    @endphp

                                    @for ($i = $currentYear + 1; $i <= $currentYear + 10; $i++)
                                        @php
                                            // Convert the Gregorian year to the Buddhist calendar year
                                            $buddhistYear = $i + 543;
                                        @endphp
                                        <option value="{{ $i }}"
                                            {{ old('year-start') == $i ? 'selected' : '' }}>{{ $buddhistYear }}</option>
                                    @endfor
                                </select>
                                <p id="year-start-error"></p>
                            </label>



                            <label> <span>ประเภทหนังสือ</span><br>
                                <select id="type-book-id" name="type" onchange="insertSelect()"> <!-- Updated to 'type' -->
                                    <option value="">โปรดเลือกประเภทหนังสือ</option>
                                    <option value="1" {{ old('type') == '1' ? 'selected' : '' }}>หนังสือภายในบริษัท
                                    </option>
                                    <option value="2" {{ old('type') == '2' ? 'selected' : '' }}>
                                        หนังสือภายรับเข้าบริษัท</option>
                                    <option value="3" {{ old('type') == '3' ? 'selected' : '' }}>
                                        หนังสือภายส่งนอกบริษัท</option>
                                </select>
                                <p id="type-book-error"></p>
                            </label>

                        </div>
                    </div>
                    <div class="format-button">
                        <button type="submit" class="format-submit">
                            <img src="\img\Vector.png" alt="">เพิ่มรูปแบบเลขหนังสือ
                        </button>
                    </div>
                </div>
            </form>
            {{-- form_create_number_end --}}

        </div>
    </div>
    <!---------------------------------------- this popup insert format ------------------------------>



    <!---------------------------------------- this popup edit format maybe with AJAX ------------------------------>
    <div id="edit-format" class="overlay">
        <!-- Popup form -->
        <div class="popup-form">
            {{-- start_header_and_underline --}}
            <div class="popup-header">
                <h2>แก้ไขรูปแบบเลขหนังสือ</h2>
                <span class="close-button" onclick="close_edit_format()">&#10006;</span>
            </div>

            <hr>
            {{-- end_header_and_underline --}}

            {{-- form_create_number_start --}}
            <form method="POST" action="{{ route('forms.update', $form->form_id) }}" name="edit_form"
                id="edit-format-form" onsubmit="return validateFormEdit()">
                @csrf
                @method('PUT')
                <div class="content-form">
                    <div class="format-select">

                        <label> <span>ตัวอย่างรูปแบบเลขหนังสือ</span>
                            <select id="pattern-edit-id" name="pattern"> <!-- Updated to 'type' -->
                                <option value="">โปรดเลือกรูปแบบเลขหนังสือ</option>
                                <option value="1" {{ $form->form_pattern == '1' ? 'selected' : '' }}>
                                    [ชุดของตัวอักษรส่วนหัว] [จำนวนหลักของเลข] [ชุดของตัวอักษรส่วนท้าย] [ปีที่เริ่มใช้]
                                </option>
                                <option value="2" {{ $form->form_pattern == '2' ? 'selected' : '' }}> [จำนวนหลักของเลข]
                                    [ชุดของตัวอักษรส่วนท้าย] [ชุดของตัวอักษรส่วนหัว] [ปีที่เริ่มใช้] </option>
                                <option value="3" {{ $form->form_pattern == '3' ? 'selected' : '' }}>
                                    [ชุดของตัวอักษรส่วนท้าย] [ปีที่เริ่มใช้] [ชุดของตัวอักษรส่วนหัว] [จำนวนหลักของเลข]
                                </option>
                                <option value="4" {{ $form->form_pattern == '4' ? 'selected' : '' }}> [ปีที่เริ่มใช้]
                                    [ชุดของตัวอักษรส่วนหัว] [จำนวนหลักของเลข] [ชุดของตัวอักษรส่วนท้าย] </option>
                                <option value="4" {{ $form->form_pattern == '5' ? 'selected' : '' }}>
                                    [ชุดของตัวอักษรส่วนท้าย] [จำนวนหลักของเลข] [ปีที่เริ่มใช้] [ชุดของตัวอักษรส่วนหัว]
                                </option>
                                <option value="4" {{ $form->form_pattern == '6' ? 'selected' : '' }}> [ปีที่เริ่มใช้]
                                    [จำนวนหลักของเลข] [ชุดของตัวอักษรส่วนหัว] [ชุดของตัวอักษรส่วนท้าย] </option>
                            </select></label>

                    </div>
                    <div class="format-input">
                        <div class="format-line-1">
                            <label><span>ชุดของตัวอักษรส่วนหัว (กรอกไม่เกิน 10 ตัว)</span><br>
                                <input id="prefix-edit-id" type="text" name="prefix" maxlength="10"
                                    placeholder="โปรดใส่ข้อมูล" oninput="updateSelect()"> <p id="prefix-error-edit"></p></label>

                            <label> <span>จำนวนหลักของเลข (1 - 10)</span><br>
                                <select id="zerocode-edit-id" name="zero_code" onchange="updateSelect()">
                                    <!-- Updated to 'type' -->
                                    <option value="">โปรดเลือกจำนวนหลักของเลข</option>

                                    @for ($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}"
                                            {{ $form->form_pattern == $i ? 'selected' : '' }}>
                                            {{ $i }}</option>
                                    @endfor
                                </select><p id="zerocode-error-edit"></p></label>
                        </div>

                        <div class="format-line-2">
                            <label><span>ชุดของตัวอักษรส่วนท้าย (กรอกไม่เกิน 10 ตัว)</span><br>
                                <input id="suffix-edit-id" type="text" name="suffix" maxlength="10"
                                    placeholder="โปรดใส่ข้อมูล" oninput="updateSelect()">
                                    <p id="suffix-error-edit"></p></label>

                            <label> <span>จำนวนหลักของปี (ปป / ปปปป)</span><br>
                                <select id="year-edit-id" name="type_year" onchange="updateSelect()">
                                    <!-- Updated to 'type' -->
                                    <option value="">โปรดเลือกจำนวนหลักของปี</option>
                                    <option value="yy" {{ $form->form_year == 'yy' ? 'selected' : '' }}>ปป</option>
                                    <option value="yyyy" {{ $form->form_year == 'yyyy' ? 'selected' : '' }}>ปปปป</option>
                                </select> <p id="year-error-edit"></p></label>
                        </div>

                        <div class="format-line-3">

                            <label>
                                <span>ปีที่เริ่มใช้</span><br>
                                <select id="year-start-edit-id" name="year_start" onchange="updateSelect()">
                                    <!-- Updated to 'type' -->
                                    <option value="">โปรดเลือกปีที่เริ่มใช้</option>

                                    @php
                                        $currentYear = date('Y');
                                    @endphp

                                    @for ($i = $currentYear + 1; $i <= $currentYear + 10; $i++)
                                        @php
                                            // Convert the Gregorian year to the Buddhist calendar year
                                            $buddhistYear = $i + 543;
                                        @endphp
                                        <option value="{{ $i }}"
                                            {{ $form->form_year_start  == $i ? 'selected' : '' }}>{{ $buddhistYear }}</option>
                                    @endfor
                                </select>
                                <p id="year-start-error-edit"></p>
                            </label>

                            <label> <span>ประเภทหนังสือ</span><br>
                                <select id="type-book-edit-id" name="type"> <!-- Updated to 'type' -->
                                    <option value="">โปรดเลือกประเภทหนังสือ</option>
                                    <option value="1" {{ $form->form_type == '1' ? 'selected' : '' }}>
                                        หนังสือภายในบริษัท
                                    </option>
                                    <option value="2" {{ $form->form_type == '2' ? 'selected' : '' }}>
                                        หนังสือภายรับเข้าบริษัท</option>
                                    <option value="3" {{ $form->form_type == '3' ? 'selected' : '' }}>
                                        หนังสือภายส่งนอกบริษัท</option>
                                </select>
                                <p id="type-book-error-edit"></p></label>

                        </div>
                    </div>
                    <div class="format-button">
                        <button type="submit" class="format-submit">
                            <img src="\img\Vector.png" alt="">เพิ่มรูปแบบเลขหนังสือ
                        </button>
                    </div>
                </div>
            </form>
            {{-- form_create_number_end --}}

        </div>
    </div>
    <!---------------------------------------- this popup edit format maybe with AJAX------------------------------>


    {{-- jquery data table link start --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    {{-- jquery data table link end --}}

    <script type="text/javascript" src="{{ URL::asset('js/data_table.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/popup.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/format_display.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/validate_setting.js') }}"></script>

@endsection
