<?php
// Start the session if it hasn't been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function ErrorMessage() {
    if (isset($_SESSION["ErrorMessage"])) {
        $message = htmlentities($_SESSION["ErrorMessage"]);
        $_SESSION["ErrorMessage"] = null; // Clear the session after displaying the message

        return <<<HTML
        <div id="errorToast" class="toast align-items-center text-white bg-danger border-0 position-fixed top-10 end-0 translate-middle-x mt-3" role="alert" aria-live="assertive" aria-atomic="true" style="z-index: 11050; max-width: 400px;">
            <div class="toast-header bg-danger text-white">
                <strong class="me-auto">Error</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">$message</div>
        </div>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let errorToast = new bootstrap.Toast(document.getElementById('errorToast'));
                errorToast.show();
                setTimeout(() => { errorToast.hide(); }, 5000);
            });
        </script>
        HTML;
    }
}

function SuccessMessage() {
    if (isset($_SESSION["SuccessMessage"])) {
        $message = htmlentities($_SESSION["SuccessMessage"]);
        $_SESSION["SuccessMessage"] = null; // Clear the session after displaying the message

        return <<<HTML
        <div id="successToast" class="toast align-items-center text-white bg-success border-0 position-fixed top-10 end-0 translate-middle-x mt-3" role="alert" aria-live="assertive" aria-atomic="true" style="z-index: 11050; max-width: 400px;">
            <div class="toast-header bg-success text-white">
                <strong class="me-auto">Success</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">$message</div>
        </div>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let successToast = new bootstrap.Toast(document.getElementById('successToast'));
                successToast.show();
                setTimeout(() => { successToast.hide(); }, 5000);
            });
        </script>
        HTML;
    }
}
