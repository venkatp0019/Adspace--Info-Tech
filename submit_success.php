<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Submission Successful</title>
<style>
* { box-sizing: border-box; font-family: Poppins, sans-serif; }
body {
  background: linear-gradient(135deg,#dbeafe,#eff6ff);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}
.box {
  background: #fff;
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(2,6,23,0.08);
  text-align: center;
  max-width: 90%;
  transform: translateY(30px);
  opacity: 0;
  animation: slideUp 0.7s forwards;
}
@keyframes slideUp {
  to { transform: translateY(0); opacity: 1; }
}
h3 {
  color: #16a34a;
  margin-bottom: 12px;
  font-size: 28px;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
}
p {
  color: #334155;
  font-size: 16px;
  margin-bottom: 8px;
}
a {
  display: inline-block;
  margin-top: 18px;
  padding: 10px 20px;
  border-radius: 8px;
  background: linear-gradient(90deg,#3b82f6,#2563eb);
  color: #fff;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s;
}
a:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(59,130,246,0.3);
}
.count {
  color: #1d4ed8;
  font-weight: 700;
  margin-top: 6px;
}
</style>
</head>
<body>
<div class="box">
  <h3>✅ Submitted Successfully!</h3>
  <p>Thank you — we will contact you within 24 hours.</p>
  <p class="count">Redirecting back in <span id="t">3</span>s...</p>
  <a href="index.html">Go Back Now</a>
</div>

<script>
// Countdown redirect
let t = 10;
const el = document.getElementById('t');
const iv = setInterval(() => {
  t--;
  el.textContent = t;
  if (t <= 0) {
    clearInterval(iv);
    window.location = 'index.html';
  }
}, 1000);
</script>
</body>
</html>
