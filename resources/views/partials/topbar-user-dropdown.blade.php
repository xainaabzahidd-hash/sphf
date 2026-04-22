<!-- Topbar User Dropdown -->
<div class="shrink-0 user-dropdown" data-kt-dropdown="true" data-kt-dropdown-offset="10px, 10px"
    data-kt-dropdown-offset-rtl="-20px, 10px" data-kt-dropdown-placement="bottom-end"
    data-kt-dropdown-placement-rtl="bottom-start" data-kt-dropdown-trigger="click">

    <!-- Avatar Toggle -->
    <div class="shrink-0 cursor-pointer" data-kt-dropdown-toggle="true">
        <img alt="" class="size-9 shrink-0 rounded-full"
            src="{{ asset('assets/media/avatars/icons8-profile-48.png') }}" />
    </div>

    <!-- Dropdown Menu -->
    <div class="kt-dropdown-menu w-[250px]" data-kt-dropdown-menu="true">
        <div class="flex items-center justify-between gap-1.5 px-2.5 py-1.5">
            <div class="flex items-center gap-2">
                <img alt="" class="size-9 shrink-0 rounded-full"
                    src="{{ asset('assets/media/avatars/icons8-profile-48.png') }}" />
                <div class="flex flex-col gap-1.5">
                    <span class="text-sm font-semibold leading-none text-foreground">
                        {{ Auth::user()->name }}
                    </span>
                    <a class="hover:text-primary text-xs font-medium leading-none text-secondary-foreground"
                        href="#">
                        {{ Auth::user()->email }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex flex-col gap-3.5 px-2.5 pt-1.5">
            {{-- <a href="{{ route('zone.index') }}" class="kt-btn kt-btn-outline w-full justify-center text-center">
                Admin
            </a> --}}

            <!-- Edit Profile Button -->
            <button type="button" id="editProfileBtn" data-id="{{ Auth::id() }}"
                class="kt-btn profile-edit-btn kt-btn-outline w-full justify-center text-center">
                Edit Profile
            </button>
        </div>

        <!-- Logout -->
        <div class="mb-2.5 flex flex-col gap-3.5 px-2.5 pt-1.5">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="kt-btn kt-btn-outline w-full justify-center">
                    Log out
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Topbar Edit Profile Modal -->
<!-- Edit Profile Modal -->
<div id="editProfileModal" class="modalEditProfile hidden management">

    <div class="modal-content kt-scrollable-y-auto">
        <!-- Modal Header -->
        <div class="modal-header">
            <h2 id="modalTitleProfile">Edit Profile</h2>
            <button id="closeProfileModal">✕</button>
        </div>

        <!-- Modal Body -->

        <div class="modal-body">
            <input type="hidden" id="userIdEditProfile" name="user_id">
            <div class="mb-4">
                <label for="usernameEditProfile" class="block font-medium mb-1">Username</label>
                <input type="text" id="usernameEditProfile" name="username" class="w-full border rounded-lg p-2 inputusers"
                    placeholder="Enter your username" value="">
            </div>

            <div class="mb-4">
                <label for="emailEditProfile" class="block font-medium mb-1">Email</label>
                <input type="email" id="emailEditProfile" name="email" class="w-full border rounded-lg p-2 inputusers"
                    placeholder="Enter your Email" value="">
            </div>
            <div class="mb-4 relative w-full">
                <label for="passwordEditProfile" class="block font-medium mb-1">Password</label>
                <input type="password" id="passwordEditProfile" name="password"
                    class="w-full border rounded-lg p-2 pr-10 inputusers"
                    placeholder="Enter your Password" value="">

                <!-- Eye icon inside input -->
                <span id="togglePasswordEditProfile"
                    class="absolute right-2 cursor-pointer flex items-center justify-center" style="top: 53%;">
                    <svg id="eyeIconEditProfile" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6f7275ff"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <!-- Eye outline -->
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <!-- Pupil -->
                        <circle cx="12" cy="12" r="3"></circle>
                        <!-- Slash line hidden by default -->
                        <line id="eyeSlashEditProfile" x1="1" y1="1" x2="23" y2="23" stroke="#6f7275ff" stroke-width="2"
                            stroke-linecap="round" style="display:none;"></line>
                    </svg>
                </span>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
            <button id="cancelEditProfile">Cancel</button>
            <button id="saveBtnEditProfile">Update</button>
        </div>
    </div>
</div>




<!-- jQuery Modal Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('togglePasswordEditProfile');
        const password = document.getElementById('passwordEditProfile');
        const eyeIcon = document.getElementById('eyeIconEditProfile');
        const eyeSlash = document.getElementById('eyeSlashEditProfile');

        togglePassword.addEventListener('click', () => {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            if (type === 'password') {
                eyeSlash.style.display = 'none'; // Eye open
                eyeIcon.querySelectorAll('path, circle').forEach(el => el.setAttribute('stroke', '#6f7275ff'));
            } else {
                eyeSlash.style.display = 'block'; // Eye closed
                eyeIcon.querySelectorAll('path, circle').forEach(el => el.setAttribute('stroke', '#6f7275ff'));
            }
        });
    });
    $('#editProfileBtn').on('click', function(e) {
        $('#editProfileModal').removeClass('hidden').addClass('show');

        const $modal = $('#editProfileModal');
        const userId = $(this).data('id');
        let originalUser = null;

        const $username = $('#usernameEditProfile');
        const $email = $('#emailEditProfile');
        const $password = $('#passwordEditProfile');

        // Fetch user info
        $.get(`/users/${userId}/edit`, function(userRes) {
            originalUser = userRes;

            $username.val(originalUser.name);
            $email.val(originalUser.email);
            $password.val('');
        });

        $('#saveBtnEditProfile').off('click').on('click', function() { // use off to prevent multiple bindings
            const newUsername = $username.val();
            const newEmail = $email.val();
            const newPassword = $password.val().trim();

            if (!newUsername || !newEmail) {
                toastr.error("All fields are required");
                return;
            }

            let data = {
                username: newUsername,
                email: newEmail,
                _token: $('meta[name="csrf-token"]').attr("content"),
                districts: originalUser.districts,
                division_id: originalUser.division_id,
                role_id: originalUser.role_id,
                active: originalUser.active,
                platform_type: originalUser.platform_type
            };

            if (newPassword) {
                data.password = newPassword;
            }

            $.ajax({
                url: `/edit-profile/${userId}`,
                type: 'POST',
                data: data,
                success: function(res) {
                    toastr.success(res.message);

                    // Check if email or password changed
                    const emailChanged = newEmail !== originalUser.email;
                    const passwordChanged = !!newPassword;
                    if (emailChanged || passwordChanged) {
                        setTimeout(function() {
                            window.location.href = '/login';
                        }, 1000);
                    } else {
                        $modal.removeClass('show').addClass('hidden');
                    }
                },
                error: function(err) {
                    toastr.error(err.responseJSON?.message || "Something went wrong!");
                }
            });
        });
    });


    $('#closeProfileModal, #cancelEditProfile').on('click', function() {
        $('#editProfileModal').addClass('hidden');
        $('#editProfileModal').removeClass('show');
    });
</script>