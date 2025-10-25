<div id="loader" style="position:fixed; width:100%; height:100%; background:#f8f1e4; display:flex; justify-content:center; align-items:center; z-index:9999; flex-direction:column;">
    <!-- Logo SMK Giri dengan animasi -->
    <div style="position:relative; width:100px; height:100px;">
        <img src="./img/smkgiri.png" alt="Logo" style="width:80px; height:80px; object-fit:contain; animation: bounce 2s infinite;">
        <!-- Uap animasi di atas logo -->
        <svg width="40" height="40" viewBox="0 0 40 40" style="position:absolute; top:-30px; left:20px;">
            <path d="M5,30 C6,25 4,20 5,15" stroke="#6b4f3f" stroke-width="2" fill="none">
                <animate attributeName="opacity" values="0;1;0" dur="2s" repeatCount="indefinite"/>
            </path>
            <path d="M15,30 C16,25 14,20 15,15" stroke="#6b4f3f" stroke-width="2" fill="none">
                <animate attributeName="opacity" values="0;1;0" dur="2s" repeatCount="indefinite"/>
            </path>
        </svg>
    </div>

    <p style="margin-top:20px; font-family:sans-serif; font-weight:bold; color:#6b4f3f;">Loading...</p>
</div>

<div id="main-content" style="display:none;">
    <!-- Isi halaman utama -->
</div>

<style>
@keyframes bounce {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    25% { transform: translateY(-5px) rotate(-2deg); }
    50% { transform: translateY(-10px) rotate(2deg); }
    75% { transform: translateY(-5px) rotate(-1deg); }
}
</style>

<script>
window.addEventListener("load", function(){
    setTimeout(function(){
        const loader = document.getElementById("loader");
        loader.style.transition = "opacity 0.5s ease";
        loader.style.opacity = 0;
        setTimeout(function(){
            loader.style.display = "none";
            document.getElementById("main-content").style.display = "block";
        }, 500);
    }, 2500);
});
</script>
