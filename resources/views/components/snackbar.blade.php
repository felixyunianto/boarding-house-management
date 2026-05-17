@if (session('success'))
<div
    class="snackbar snackbar-success"
    id="snackbar">
    <i class="mdi mdi-check-circle-outline"></i>
    <span>
        {{ session('success') }}
    </span>
</div>
@endif

@if (session('error'))
<div
    class="snackbar snackbar-error"
    id="snackbar">
    <i class="mdi mdi-alert-circle-outline"></i>
    <span>
        {{ session('error') }}
    </span>
</div>
@endif

<script>
    const snackbar =document.getElementById('snackbar');
    
    if (snackbar) {
        setTimeout(() => {
            snackbar.style.opacity = '0';
            snackbar.style.transform =
                'translateY(20px)';
        }, 3000);
    }
</script>