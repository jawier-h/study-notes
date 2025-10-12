document.addEventListener("DOMContentLoaded",()=>{const f=document.getElementById("loginForm");if(!f)return;
f.addEventListener("submit",e=>{if(!f.username.value.trim()||!f.password.value.trim()){e.preventDefault();alert("Isi semua data!");}})});
