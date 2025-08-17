<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Required meta tags -->

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Skydash Admin</title>

    <!-- plugins:css -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="/vendors/feather/feather.css">
    <link rel="stylesheet" href="/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="/vendors/css/vendor.bundle.base.css">

    <!-- endinject -->

    <!-- Plugin css for this page -->

    <link rel="stylesheet" href="/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" type="text/css" href="/usertemplate/js/select.dataTables.min.css">

    <!-- End plugin css for this page -->

    <!-- inject:css -->

    <link rel="stylesheet" href="/css/vertical-layout-light/style.css">

    <!-- endinject -->

    <link rel="shortcut icon" href="/images/favicon.png" />
</head>
<style>
    .chat-list {
        max-height: 500px;
        overflow-y: auto;
    }

    .chat-item {
        display: flex;
        align-items: center;
        padding: 10px;
        cursor: pointer;
    }

    .chat-item:hover {
        background-color: #f5f5f5;
    }

    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-right: 10px;
    }

    .chat-details {
        flex: 1;
    }

    .chat-title {
        display: flex;
        align-items: center;
        padding: 10px;
    }

    .chat-message {
        display: flex;
        margin-bottom: 10px;
    }

    .message-avatar {
        margin-right: 10px;
    }

    .message-content {
        background-color: #f2f2f2;
        padding: 10px;
        border-radius: 10px;
    }

    .sender .message-content {
        background-color: #dcf8c6;
    }

    .card-footer {
        padding: 10px;
    }

    .chat-window {
        max-height: 500px;
        overflow-y: auto;
    }

    .chat-message-container {
        min-height: 400px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        background-color: #ffffff;
        ;
        margin-bottom: 10px;
    }

    .chat-message.sender {
        margin-bottom: 10px;
        text-align: left;
    }

    .chat-message.receiver {
        margin-bottom: 10px;
        text-align: right;
    }

    .list-group-item.active {
        z-index: 2;
        color: #fff;
        background-color: #4B49AC;
        border-color: #4B49AC;
    }

    .chat-message {
        display: flex;
        align-items: center;
        margin: 10px 0;
    }

    .chat-message .message-avatar img {
        width: 40px;
        height: 40px;
    }

    .chat-message .message-content {
        display: inline-block;
        padding: 10px;
        border-radius: 5px;
        background-color: #f1f1f1;
        margin: 0 10px;
        max-width: 70%;
    }

    .chat-message.sender .message-content {
        background-color: #d1e7dd;
        /* Example color for sender */
        text-align: right;
        margin-left: auto;
        /* Align right */
    }

    .chat-message.sender {
        flex-direction: row-reverse;
    }

    .chat-message .timestamp {
        font-size: 0.8em;
        color: #888;
    }

    .chat-message.sender .timestamp {
        margin-right: 10px;
    }

    .profile_card {
        display: flex;
        align-items: center;
        padding: 15px;
        margin: 10px 0;
        background-color: #f8f9fa;
        /* Light background color */
        border-radius: 10px;
        /* Rounded corners */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        /* Subtle shadow */
        transition: transform 0.2s;
        /* Animation for hover effect */
    }

    .profile_card:hover {
        transform: translateY(-5px);
        /* Lift the card on hover */
    }

    .profile_img {
        width: 60px;
        /* Avatar size */
        height: 60px;
        margin-right: 15px;
        border: 2px solid #007bff;
        /* Border color matching badge */
    }

    .chat-details {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .profile_name {
        font-size: 1.1em;
        /* Slightly larger font size */
        font-weight: bold;
        color: #343a40;
        /* Darker text color */
        margin-bottom: 5px;
    }

    .badge-primary {
        background-color: #007bff;
        /* Badge background color */
        color: #fff;
        /* Badge text color */
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 0.9em;
        align-self: flex-start;
        /* Align the badge to the start */
    }
</style>

<body>

    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->

        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->


            <!-- partial -->
            <!-- partial:partials/_sidebar.html -->

            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-md-12 grid-margin">
                            <div class="text-right mt-3 mb-3 content-center">
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">⬅ Go to
                                    Dashboard</a>
                            </div>
                            <div class="row">



                                <br>
                                <div class="col-md-12 mt-4 grid-margin">
                                    <div class="row">
                                        <!-- Left column: Chat list -->
                                        <div class="col-md-4 col-lg-3">
                                            <div class="card shadow-sm">
                                                <div class="card-header bg-primary text-white">
                                                    <h4 class="mb-0">Chats</h4>
                                                </div>
                                                <div class="list-group chat-list" id="chatList"
                                                    style="max-height: 500px; overflow-y: auto;">
                                                    <ul class="list-group list-group-flush">
                                                        @foreach ($admins as $admin)
                                                            <li
                                                                class="list-group-item d-flex align-items-center chat-item">
                                                                <img src="{{ asset('storage/' . $admin->photo) }}"
                                                                    class="profile_img rounded-circle mr-3"
                                                                    style="width: 40px; height: 40px;"
                                                                    alt="Profile Picture">
                                                                <div class="profile_info">
                                                                    <span
                                                                        class="profile_name font-weight-bold">{{ $admin->name }}</span>
                                                                    <span class="id"
                                                                        style="display: none;">{{ $admin->id }}</span>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right column: Chat area -->
                                        <div class="col-md-8 col-lg-9">
                                            <div class="card shadow-sm">
                                                <div class="card-header bg-primary text-white">
                                                    <div class="d-flex align-items-center">
                                                        <img id="chat_img" src="" class="rounded-circle mr-3"
                                                            alt="Profile Picture" style="width: 40px; height: 40px;">
                                                        <h4 class="mb-0" id="chat_name">Chatting with</h4>
                                                    </div>
                                                </div>

                                                <div class="card-body chat-window"
                                                    style="height: 400px; overflow-y: auto;">
                                                    <div class="chat-message-container" id="chatMessageContainer">
                                                        <!-- Chat messages will be dynamically loaded here -->
                                                    </div>
                                                </div>

                                                <div class="card-footer">
                                                    <form id="messageForm" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="receiver_id" id="receiver_id">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control"
                                                                placeholder="Type your message here..."
                                                                id="messageInput" name="message">
                                                            <button class="btn btn-primary" type="submit"
                                                                id="sendMessageButton">Send</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                    <div class="col-12 grid-margin stretch-card">
                        <div class="card">

                        </div>
                    </div>



                    <!-- content-wrapper ends -->
                    <!-- partial:partials/_footer.html -->

                    <!-- partial -->
                </div>
                <!-- main-panel ends -->
            </div>
            <!-- page-body-wrapper ends -->
        </div>
        <script src="{{ asset('/build/assets/app-D1ylovWN.js') }}"></script>

        <!-- container-scroller -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
        <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>


        <!-- plugins:js -->
        <script src="/vendors/js/vendor.bundle.base.js"></script>
        <!-- endinject -->
        <!-- Plugin js for this page -->
        <script src="/vendors/chart.js/Chart.min.js"></script>
        <script src="/vendors/datatables.net/jquery.dataTables.js"></script>
        <script src="/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
        <script src="/js/dataTables.select.min.js"></script>

        <!-- End plugin js for this page -->
        <!-- inject:js -->
        <script src="/js/off-canvas.js"></script>
        <script src="/js/hoverable-collapse.js"></script>
        <script src="/js/template.js"></script>
        <script src="/js/settings.js"></script>
        <script src="/js/todolist.js"></script>
        <!-- endinject -->
        <!-- Custom js for this page-->
        <script src="/js/dashboard.js"></script>
        <script src="/js/Chart.roundedBarCharts.js"></script>
        <!-- End custom js for this page-->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


        <script src="https://cdnjs.cloudflare.com/ajax/libs/pusher/7.0.3/pusher.min.js"></script>
        <!-- Initialize Pusher -->
        <script>
            var pusher = new Pusher('c5111d86531c6f274f6d', {
                cluster: 'ap2',
                encrypted: true
            });

            var channel = pusher.subscribe('admin-messages');

            channel.bind('admin-message', function(data) {
                console.log('Message received:', data);

                let messageHtml = `
            <div class="chat-message receiver">
                <div class="message-avatar">
                    <img src="${data.admin.image}" class="rounded-circle avatar" alt="${data.admin.name} Avatar">
                </div>
                <div class="message-content">
                    <p><strong>${data.admin.name}:</strong> ${data.message}</p>
                    <div class="timestamp">${new Date(data.created_at).toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}</div>
                </div>
            </div>`;

                $('#chatMessageContainer').append(messageHtml);
                setTimeout(() => {
                    $('#chatMessageContainer').scrollTop($('#chatMessageContainer')[0].scrollHeight);
                }, 100);
            });
        </script>

        <!-- Handle chat list click and message send -->
        <script>
            $(document).ready(function() {
                const userAvatar = '{{ asset('storage/' . Auth::user()->photo) }}';
                const userName = '{{ Auth::user()->name }}';

                $('.chat-item').on('click', function() {
                    const profileImage = $(this).find('.profile_img').attr('src');
                    const profileName = $(this).find('.profile_name').text();
                    const receiverId = $(this).find('.id').text();

                    $('#receiver_id').val(receiverId);
                    $('#chat_img').attr('src', profileImage);
                    $('#chat_name').text('Chatting with ' + profileName);

                    $.ajax({
                        url: '{{ route('fetch.messagesFromSellerToAdmin') }}',
                        method: 'GET',
                        data: {
                            receiver_id: receiverId
                        },
                        success: function(response) {
                            $('#chatMessageContainer').empty();

                            response.messages.forEach(function(msg) {
                                const isSender = msg.sender_id == '{{ Auth::id() }}';
                                const avatar = isSender ? userAvatar : profileImage;
                                const name = isSender ? userName : profileName;
                                const time = new Date(msg.created_at).toLocaleTimeString(
                                    [], {
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    });

                                const html = `
                            <div class="chat-message ${isSender ? 'sender' : 'receiver'}">
                                <div class="message-avatar">
                                    <img src="${avatar}" class="rounded-circle avatar" alt="User Avatar">
                                </div>
                                <div class="message-content">
                                    <p><strong>${name}:</strong> ${msg.message}</p>
                                    <div class="timestamp">${time}</div>
                                </div>
                            </div>`;
                                $('#chatMessageContainer').append(html);
                            });

                            setTimeout(() => {
                                $('#chatMessageContainer').scrollTop($(
                                    '#chatMessageContainer')[0].scrollHeight);
                            }, 100);
                        },
                        error: function(err) {
                            console.error('Error loading messages:', err);
                            toastr.error('Could not fetch messages');
                        }
                    });
                });

                $('#messageForm').on('submit', function(e) {
                    e.preventDefault();

                    const message = $('#messageInput').val().trim();
                    const receiverId = $('#receiver_id').val();

                    if (!message) {
                        alert("Message cannot be empty.");
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: '{{ route('send.Messageofsellertoadmin') }}',
                        data: {
                            _token: $('input[name="_token"]').val(),
                            message: message,
                            receiver_id: receiverId
                        },
                        beforeSend: function() {
                            $('#sendMessageButton').text('Sending...').attr('disabled', true);
                        },
                        success: function(res) {
                            if (res.success) {
                                toastr.success(res.message, "Success");

                                const time = new Date().toLocaleTimeString([], {
                                    hour: '2-digit',
                                    minute: '2-digit'
                                });
                                const html = `
                            <div class="chat-message sender">
                                <div class="message-avatar">
                                    <img src="${userAvatar}" class="rounded-circle avatar" alt="User Avatar">
                                </div>
                                <div class="message-content">
                                    <p><strong>${userName}:</strong> ${message}</p>
                                    <div class="timestamp">${time}</div>
                                </div>
                            </div>`;

                                $('#chatMessageContainer').append(html);
                                $('#messageInput').val('');

                                setTimeout(() => {
                                    $('#chatMessageContainer').scrollTop($(
                                        '#chatMessageContainer')[0].scrollHeight);
                                }, 100);
                            } else {
                                toastr.error(res.message, "Error");
                            }
                        },
                        error: function(xhr) {
                            console.error('Failed:', xhr.responseJSON?.message);
                            toastr.error('Failed to send message');
                        },
                        complete: function() {
                            $('#sendMessageButton').text('Send').attr('disabled', false);
                        }
                    });
                });
            });
        </script>


</body>

</html>
