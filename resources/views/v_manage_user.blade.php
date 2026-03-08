{{--
* v_manage_user
* manage user
* @Author 64160295 Dechathon Prajit
* @Create Date 7-10-2023
--}}


@extends('layout.v_layout_it_department')
@section('manage-user-menu', 'list active')

@section('it_header')
    จัดการผู้ใช้งาน
@endsection

@section('it_content')


<script type="text/javascript" src="{{ URL::asset('js/alert_popup.js') }}"></script>
{{-- login success --}}
@if (Session::has('suc_it'))
    <script>
        showAlert("{{ Session::get('suc_it') }}", "เข้าสู่ระบบสำเร็จ");
    </script>
@endif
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

@if (Session::has('delete_error'))
    <script>
        showErrorAlert("{{ Session::get('delete_error') }}", "ลบข้อมูลไม่สำเร็จ");
    </script>
@endif

    {{--
* view user
* view user in data table
* @Author 64160267 kanokpol promtha
* @Create Date 20-10-2023
--}}

    <link rel="stylesheet" href="\css\manage_user.css">

    {{-- manage-users-site start --}}
    <div class="manage-users-box">
        {{-- data table start --}}
        <table id="user-table" class="display" style="width:100%">
            {{-- head table start --}}
            <thead>
                <tr>
                    <th>ลำดับ</th> <!-- Add the new column for row numbers -->
                    <th>ชื่อ-สกุล</th>
                    <th>ชื่อผู้ใช้งาน</th>
                    <th>แผนกงาน</th>
                    <th></th>
                    <th></th>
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
                @foreach ($users as $user)
                    {{-- list data start --}}
                    <tr class="{{ $user->user_status == 0 ? 'disabled' : '' }}"
                        style="{{ $user->user_status == 0 ? 'color:#C0C0C0;' : '' }}">
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        <td>{{ $rowNumber }}</td> <!-- Display the row number -->
                        <td>{{ $user->user_firstname . ' ' . $user->user_lastname }}</td>
                        <td>{{ $user->user_username }}</td>
                        <td>
                            {{-- Add a conditional statement to display the role based on user type --}}
                            @if($user->user_type == 1)
                                ธุรการ
                            @elseif($user->user_type == 2)
                                ฝ่ายไอที
                            @elseif($user->user_type == 3)
                                ผู้จัดการโครงการ
                            @elseif($user->user_type == 4)
                                ผู้อำนวยการโครงการ
                            @else
                                Unknown Type
                            @endif
                        </td>
                        <td>
                            {{-- <form action="{{route('user.id',$user->user_id)}}" method="GET" > --}}
                            {{-- @csrf --}}
                            {{-- @method('get') --}}
                            {{-- <button type="submit"> --}}

                            <div id="edit"
                                onclick="{{ $user->user_status == 1 ? 'open_popup(' . $user->user_id . ", '" . $user->user_firstname . "', '" . $user->user_lastname . "', '" . $user->user_phone . "', '" . $user->user_email . "', '" . $user->user_username . "', '" . $user->user_type . "', '" . $user->user_password . "')" : '' }}">
                                <i class='bx bxs-edit'></i>
                            </div>
                            {{-- </button> --}}
                            </form>
                        </td>

                        {{--
* open_popup function
* ajax to display detail of user
* @Author 64160295 Dechathon Prajit
* @Create Date 29-11-2023
--}}
                        <script>
                            function open_popup(user_id, user_firstname, user_lastname, user_phone, user_email, user_username, user_type,
                                user_password) {
                                console.log('Sending user_id:', user_id);

                                $.ajax({
                                    type: 'POST',
                                    url: '/set_selected_user',
                                    data: {
                                        user_id: user_id,
                                        user_firstname: user_firstname,
                                        user_lastname: user_lastname,
                                        user_phone: user_phone,
                                        user_email: user_email,
                                        user_username: user_username,
                                        user_type: user_type,
                                        user_password: user_password
                                    },
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function(data) {
                                        // Handle the response from the server, if needed
                                        console.log(data);
                                        user_id = data.user_id;
                                        document.getElementById("edit-user").style.display = "block";
                                        document.getElementById("name-id").value = user_firstname;
                                        document.getElementById("surname-id").value = user_lastname;
                                        document.getElementById("tel-id").value = user_phone;
                                        document.getElementById("email-id").value = user_email;
                                        document.getElementById("username-id").value = user_username;
                                        document.getElementById("type-id").value = user_type;
                                        document.getElementById("password-id").value = user_password;
                                        document.getElementById("edit-user-form").action = '/update/' + user_id;
                                    },
                                    error: function(error) {
                                        console.error('Error:', error);
                                    }
                                });
                            }
                        </script>

                        {{--
* disable_user function
* ajax to change status of user
* @Author 64160295 Dechathon Prajit
* @Create Date 29-11-2023
--}}
                        <td>
                            <div id="block">
                                <i class='bx bx-block'
                                    onclick="disable_user(event, {{ $user->user_id }},'{{ csrf_token() }}')"></i>
                            </div>
                        </td>
                        <script>
                            function disable_user(event, user_id, csrf_token) {
                                event.preventDefault();

                                $.ajax({
                                    type: 'PUT',
                                    url: '/user_disable/' + user_id,
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': csrf_token,
                                    },
                                    success: function(data) {
                                        console.log(data);
                                            // Reload the page
                                        location.reload();
                                    },
                                    error: function(error) {
                                        console.error('Error:', error);
                                    }
                                });
                            }
                        </script>
                        <td>
                            <div id="un-block"><i class='bx bxs-user-check'
                                    onclick="enable_user({{ $user->user_id }},'{{ csrf_token() }}')"></i></div>
                        </td>
                        {{--
* enable_user function
* ajax to change status of user
* @Author 64160295 Dechathon Prajit
* @Create Date 29-11-2023
--}}
                        <script>
                            function enable_user(user_id, csrf_token) {
                                $.ajax({
                                    type: 'PUT',
                                    url: '/user_enable/' + user_id,
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': csrf_token,
                                    },
                                    success: function(data) {
                                        console.log(data);
                                            // Reload the page
                                            location.reload();
                                    },
                                    error: function(error) {
                                        console.error('Error:', error);
                                    }
                                });
                            }
                        </script>
                        {{--
* delete user button
* sending request to delete user
* @Author 64160295 Dechathon Prajit
* @Create Date 29-11-2023
--}}
                        <td>
                            <form action="{{ route('users.delete', $user->user_id) }}" method="post" onsubmit="return confirmDelete(this);">
                                @csrf
                                @method('DELETE')
                                <!-- Your other user information display goes here -->
                                <div id="del">
                                    <button type="submit">
                                        <i class='bx bxs-message-square-x'></i>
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
    {{-- manage-users-site end --}}
    {{--
* v_edit_user
* edit_ user
* @Author 64160067 Buntita
* @Create Date 23-10-2023
--}}

    {{--
* v_edit_user
* edit_ user
* @Edit 64160267 kanokpol promtha
* @Create Date 24-10-2023
--}}


    @foreach ($users as $user)
        <!-- The overlay start -->
        <div id="edit-user" class="overlay">
            <!-- Popup form -->
            <div class="popup-form">
                <div class="popup-header">
                    <h2>แก้ไขข้อมูลผู้ใช้งาน</h2>
                    <span id="edit-user" class="close-button" onclick="close_popup()">&#10006;</span>
                </div>

                <hr>

                {{-- form start --}}
                <form method="POST" action="{{ route('users.update', $user->user_id) }}" name="edit_user"
                    class="edit-form" id="edit-user-form">
                    @csrf
                    @method('PUT')
                    {{-- input-form start --}}
                    <div class="input-form">
                        {{-- form-right start --}}
                        <div class="form-right">
                            <div class="line-1">
                                {{-- name start --}}
                                <div class="name">
                                    <label><span>ชื่อ</span><br>
                                        <input id="name-id" type="text" name="first_name" oninput="validate_name()" value=""
                                            placeholder="โปรดใส่ข้อมูล"></label>
                                            <p id="name-error"></p>
                                </div>
                                {{-- name end --}}

                                {{-- surname start --}}
                                <div class="surname">
                                    <label><span>นามสกุล</span><br>
                                        <input id="surname-id" type="text" name="last_name" oninput="validate_surname()" value=""
                                            placeholder="โปรดใส่ข้อมูล"></label>
                                            <p id="surname-error"></p>
                                </div>
                                {{-- surname end --}}
                            </div>

                            <div class="line-2">
                                {{-- tel-number start --}}
                                <div class="tel-number">
                                    <label><span>เบอร์โทรศัพท์</span><br>
                                        <input id="tel-id" type="tel" name="phone" oninput="validate_phone()" value=""
                                            placeholder="โปรดใส่ข้อมูล"></label>
                                            <p id="phone-error"></p>
                                </div>
                                {{-- tel-number end --}}

                                {{-- email start --}}
                                <div class="email">
                                    <label><span>อีเมล</span><br>
                                        <input id="email-id" type="email" name="email" oninput="validate_email()" value=""
                                            placeholder="โปรดใส่ข้อมูล"></label>
                                            <p id="email-error"></p>
                                </div>
                                {{-- email end --}}
                            </div>

                            <div class="line-3">
                                {{-- username start --}}
                                <div class="username">
                                    <label><span>ชื่อผู้ใช้งาน</span><br>
                                        <input id="username-id" type="text" name="user_name" value="" oninput="validate_user()"
                                            placeholder="โปรดใส่ข้อมูล"></label>
                                            <p id="user-error"></p>
                                </div>
                                {{-- username end --}}

                                {{-- type start --}}
                                <div class="type">
                                    <label><span>ตำแหน่ง</span><br>
                                        {{-- dropdown-type start --}}
                                        <select id="type-id" name="type" onchange="validate_type()">
                                            <option value="">โปรดเลือกตำแหน่ง</option>
                                            <option value="1" {{ $user->user_type == '1' ? 'selected' : '' }}>
                                                ฝ่ายธุรการ
                                            </option>
                                            <option value="2" {{ $user->user_type == '2' ? 'selected' : '' }}>
                                                ฝ่ายไอที
                                            </option>
                                            <option value="3" {{ $user->user_type == '3' ? 'selected' : '' }}>
                                                ผู้จัดการโครงการ
                                            </option>
                                            <option value="4" {{ $user->user_type == '4' ? 'selected' : '' }}>
                                                ผู้อำนวยการโครงการ
                                            </option>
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
                                        <input id="password-id" type="text" name="user_pass" oninput="validate_pass()"
                                            placeholder="โปรดใส่ข้อมูล"></label>
                                            <p id="pass-error"></p>
                                </div>
                                {{-- password end --}}

                            </div>
                        </div>
                        {{-- form-right end --}}

                        {{-- Your other user information display goes here --}}
                    </div>
                    {{-- input-form end --}}

                    <div id="edit" class="bottom">
                        <button type="submit" onclick="return validate_form()">
                            <img src="\img\Vector.png" alt="">บันทึกข้อมูล
                        </button>
                    </div>

                </form>
                {{-- form end --}}
            </div>
        </div>
    @endforeach
    <!-- The overlay end -->

    {{-- jquery data table link start --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    {{-- jquery data table link end --}}

    <script type="text/javascript" src="{{ URL::asset('js/data_table.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/popup.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/validate_insert.js') }}"></script>

@endsection
