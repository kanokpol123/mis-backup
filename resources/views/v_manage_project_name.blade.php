{{--
* v_manage_project_name
* manage project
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

{{--
* view project
* view project in data table
* @Author 64160267 kanokpol promtha
* @Create Date 03-12-2023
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

@if (Session::has('delete_error'))
    <script>
        showErrorAlert("{{ Session::get('delete_error') }}", "ลบข้อมูลไม่สำเร็จ");
    </script>
@endif

    {{-- manage-users-site start --}}
    <div class="manage-users-box">

        <div class="select-setting">
            <select id="type-id" name="type" size="1" onchange="redirectToRoute()">
                <option value="{{ route('manage_project_name') }}">จัดการชื่อโครงการ</option>
                <option value="{{ route('manage_setting') }}">จัดการรูปแบบเลขหนังสือ</option>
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
            <div class="add-format" onclick="insert_project()">
                เพิ่ม
            </div>
        </div>

        {{-- data table start --}}
        <table id="user-table" class="display" style="width:100%">
            {{-- head table start --}}
            <thead>
                <tr>
                    <th style="width: 10%">ลำดับ</th> <!-- Add the new column for row numbers -->
                    <th style="width: 74%">ชื่อโครงการ</th>
                    <th style="width: 8%"></th>
                    <th style="width: 8%"></th>
                </tr>
            </thead>
            {{-- head table end --}}

            {{-- body table start --}}
            <tbody>

                @php
                    $rowNumber = 1; // Initialize a row number counter
                @endphp

                {{-- loop data table start --}}
                @foreach ($projects as $project)
                    {{-- list data start --}}
                    <tr>
                        <td>{{ $rowNumber }}</td> <!-- Display the row number -->
                        <td>{{ $project->project_name }}</td>

                        {{-- edit button start --}}
                        <td>
                            <a href="#" id="edit" class="edit-c"><i class='bx bxs-edit'></i></a>
                        </td>
                        {{-- edit button end --}}

                        {{-- delete button start --}}
                        <td>
                            <form action="{{ route('projects.delete', $project->project_id) }}" method="post"
                                onsubmit="return confirmDelete(this);">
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
                        {{-- delete button end --}}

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
    <div id="insert-project" class="overlay">
        <!-- Popup form -->
        <div class="popup-form">
            {{-- start_header_and_underline --}}
            <div class="popup-header">
                <h2>เพิ่มชื่อโครงการ</h2>
                <span class="close-button" onclick="close_insert_project()">&#10006;</span>
            </div>

            <hr>
            {{-- end_header_and_underline --}}

            {{-- form_start --}}
            <form action="{{ route('create_project') }}" method="POST" id="insert-project-form" onsubmit="return validateFormProject()">
                @csrf

                {{-- input-form start --}}
                <div class="project-form">
                    <div class="project-line">
                        {{-- name start --}}
                        <div class="name">
                            <label><span>ชื่อโครงการ</span><br>
                                <input id="project-id" type="text" name="project_name""
                                    placeholder="โปรดใส่ข้อมูล" oninput="validate_project()">
                                    <p id="project-error"></p></label>
                        </div>
                        {{-- name end --}}

                    </div>
                </div>
                {{-- input-form end --}}

                <div id="edit" class="project-button">
                    <button type="submit" class="project-submit">
                        <img src="\img\Vector.png" alt="">เพิ่มชื่อโครงการ
                    </button>
                </div>


            </form>


            {{-- form_end --}}
            @if (Session::has('add'))
                <script>
                    swal("Message", "{{ Session::get('add') }}", 'success', {
                        title: "เพิ่มข้อมูลสำเร็จ",
                        icon: "success",
                        buttons: false,
                        closeOnClickOutside: true,
                        timer: 2000,
                    });
                </script>
            @endif

        </div>
    </div>
    <!---------------------------------------- this popup insert format ------------------------------>



    <!---------------------------------------- this popup edit format maybe with AJAX ------------------------------>
    <div id="edit-project" class="overlay">
        <!-- Popup form -->
        <div class="popup-form">
            {{-- start_header_and_underline --}}
            <div class="popup-header">
                <h2>แก้ไขชื่อโครงการ</h2>
                <span class="close-button" onclick="close_edit_format()">&#10006;</span>
            </div>
            <hr>
            {{-- end_header_and_underline --}}

            {{-- form_start --}}
            <form action="{{ route('projects.update', $project->project_id) }}" method="POST" id="edit-project-form"
                onsubmit="return validateFormProjecEdit()">
                @csrf
                @method('PUT')

                {{-- ---------------------------------------------------------- แก้ไข css ตรงนี้  ---------------------------------------------------------- --}}
                {{-- input-form start --}}
                <div class="project-form">
                    <div class="project-line">
                        {{-- name start --}}
                        <div class="name">
                            <label><span>ชื่อโครงการ</span><br>
                                <input id="project-edit-id" type="text" name="project_name" class="project-name-input"
                                    value="{{ $project->project_name }}" placeholder="โปรดใส่ข้อมูล"
                                    oninput="validate_project_edit()"><p id="project-edit-error"></p></label>
                        </div>
                        {{-- name end --}}

                    </div>
                </div>
                {{-- input-form end --}}

                <div id="edit" class="project-button">
                    <button type="submit" class="project-submit">
                        <img src="\img\Vector.png" alt="">แก้ไขชื่อโครงการ
                    </button>
                </div>

                {{-- ---------------------------------------------------------- แก้ไข css ถึงตรงนี้  ---------------------------------------------------------- --}}

            </form>

            {{-- form_end --}}
            @if (Session::has('upd'))
                <script>
                    swal("Message", "{{ Session::get('upd') }}", 'success', {
                        title: "แก้ไขข้อมูลสำเร็จ",
                        icon: "success",
                        buttons: false,
                        closeOnClickOutside: true,
                        timer: 2000,
                    });
                </script>
            @endif

        </div>
    </div>

    <!---------------------------------------- this popup edit format maybe with AJAX------------------------------>


    {{-- jquery data table link start --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    {{-- jquery data table link end --}}

    <script type="text/javascript" src="{{ URL::asset('js/data_table.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/popup.js') }}"></script>


    <script type="text/javascript">
        $(document).ready(function() {
            var table = $('#user-table').DataTable();

            table.on('click', '.edit-c', function() {
                console.log('Edit link clicked');
                $tr = $(this).closest('tr');
                if ($($tr).hasClass('child')) {
                    $tr = $tr.prev('.parent');
                }

                var data = table.row($tr).data();
                console.log(data);

                // Set the value of the input field
                $('.project-name-input').val(data[1]);

                // Set the form action attribute
                $('#edit-project-form').attr('action', '/projects/' + data[0]);

                // Show your custom modal
                $('#edit-project').show();
            });
        });

        function close_edit_format() {
            // Hide your custom modal when close button is clicked
            $('#edit-project').hide();
            location.reload();
        }
    </script>

<script type="text/javascript" src="{{ URL::asset('js/validate_setting.js') }}"></script>


@endsection
