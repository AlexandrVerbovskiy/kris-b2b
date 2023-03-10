<script>
    function post(url, body, callback=()=>{}){
        const innerCallback=res=>{
            if(res.error) return showError(res.message)
            callback(res.data)
        }

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(body)
        }).then(res => res.json()).then(innerCallback).catch(e => console.log(e.message))
    }

    function activateMessage(message, type){
        document.querySelector(".message").innerHTML=`
        <div class="alert alert-${type} alert-dismissible fade show" role="alert" style="margin: 0;">
            ${message}
            <div class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="cursor: pointer;"></div>
        </div>`;
        document.querySelector(".btn-close").addEventListener("click", e=>clearTimeout(timerToCloseMessage))
        timerToCloseMessage = setTimeout(()=>document.querySelector(".message .btn-close").click(), 5000)
    }

    function showError(message) {
        activateMessage(message, "danger");
    }

    function showSuccess(message) {
        activateMessage(message, "success");
    }
</script>
</body>
