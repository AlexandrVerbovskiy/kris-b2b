<script>
    async function myGet(url, callback = () => {
    }, errorCallback = null) {
        const innerCallback = res => {
            if (res.error) {
                if (errorCallback) return errorCallback(res.message);
                return showError(res.message);
            }
            return callback(res.data)
        }

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            const json = await response.json();
            innerCallback(json);
        } catch (e) {
            console.log(e.message);
        }
    }


    async function post(url, body, callback = () => {
    }) {
        const innerCallback = res => {
            if (res.error) return showError(res.message)
            callback(res.data)
        }

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(body)
            });
            const json = await response.json();
            innerCallback(json);
        } catch (e) {
            console.log(e.message);
        }
    }

    let timerToCloseMessage = null;

    function activateMessage(message, type) {
        document.querySelector(".message").innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert" style="margin: 0;">
            ${message}
            <div class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="cursor: pointer;"></div>
        </div>`;
        if (timerToCloseMessage) clearTimeout(timerToCloseMessage);
        document.querySelector(".btn-close").addEventListener("click", e => clearTimeout(timerToCloseMessage))
        timerToCloseMessage = setTimeout(() => document.querySelector(".message .btn-close").click(), 5000)
    }

    function showError(message) {
        activateMessage(message, "danger");
    }

    function showSuccess(message) {
        activateMessage(message, "success");
    }
</script>
</body>
