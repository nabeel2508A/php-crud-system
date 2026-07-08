<?php 
include "connection.php";

$id = $_GET["id"];

$q = "SELECT * FROM student WHERE id = '$id'";

$res = mysqli_query($conn,$q);

$data = mysqli_fetch_assoc($res);

if(isset($_POST["submit"])){

    $name= $_POST["name"];
    $email= $_POST["email"];
    $age= $_POST["age"];
    $contact= $_POST["contact"];

$q="UPDATE student SET name='$name', email='$email', age='$age', contact='$contact'";
$res =mysqli_query($conn,$q);

if($res){
    echo "<script>
    alert('Data Successfully Updated')
    window.location.href= 'view.php'
    </script>";
}else{
    echo "<script>
    alert('Data Updated Failed')
    window.location.href= 'view.php'
    </script>";
}


}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Registration Form</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css"/>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    background: #f0f4f8;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
  }

  .card {
    background: #ffffff;
    border-radius: 16px;
    width: 100%;
    max-width: 460px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.08);
    overflow: hidden;
  }

  /* Header */
  .card-top {
    background: #0C447C;
    padding: 2rem 2rem 1.75rem;
  }
  .card-top-icon {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    background: rgba(255,255,255,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
    margin-bottom: 1rem;
  }
  .card-top h1 {
    font-size: 20px;
    font-weight: 600;
    color: #ffffff;
    margin-bottom: 4px;
  }
  .card-top p {
    font-size: 13px;
    color: #B5D4F4;
  }
  .steps {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 1.25rem;
  }
  .step-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
  }
  .step-dot.active {
    background: #ffffff;
    width: 24px;
    border-radius: 99px;
  }

  /* Body */
  .card-body {
    padding: 1.75rem 2rem 0.5rem;
  }
  .grid2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
  }
  .field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 14px;
  }
  .field label {
    font-size: 12px;
    font-weight: 600;
    color: #555;
    letter-spacing: 0.03em;
    display: flex;
    align-items: center;
    gap: 5px;
    text-transform: uppercase;
  }
  .field label i { font-size: 14px; }
  .req { color: #E24B4A; margin-left: 1px; }
  .input-wrap { position: relative; }
  .input-wrap i {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    color: #aaa;
    pointer-events: none;
  }
  .field input {
    height: 42px;
    border-radius: 9px;
    border: 1px solid #e0e0e0;
    background: #fafafa;
    color: #1a1a1a;
    font-size: 14px;
    padding: 0 12px 0 38px;
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
    width: 100%;
    font-family: inherit;
  }
  .field input:hover { border-color: #b0b0b0; }
  .field input:focus {
    border-color: #185FA5;
    box-shadow: 0 0 0 3px rgba(24,95,165,0.12);
    background: #fff;
  }
  .field input::placeholder { color: #bbb; }
  .field.err input {
    border-color: #E24B4A;
    box-shadow: 0 0 0 3px rgba(226,75,74,0.1);
    background: #fff;
  }
  .field.err .input-wrap i { color: #E24B4A; }
  .errmsg {
    font-size: 11.5px;
    color: #A32D2D;
    display: none;
    align-items: center;
    gap: 4px;
  }
  .field.err .errmsg { display: flex; }

  /* Footer */
  .card-footer {
    padding: 1rem 2rem 2rem;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .divider {
    height: 1px;
    background: #f0f0f0;
    margin-bottom: 4px;
  }
  .btn-primary {
    height: 44px;
    background: #185FA5;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background 0.15s, transform 0.1s;
    width: 100%;
    font-family: inherit;
  }
  .btn-primary:hover { background: #0C447C; }
  .btn-primary:active { transform: scale(0.98); }
  .btn-secondary {
    height: 40px;
    background: transparent;
    color: #888;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    font-size: 13px;
    cursor: pointer;
    width: 100%;
    transition: background 0.15s, color 0.15s;
    font-family: inherit;
  }
  .btn-secondary:hover { background: #f5f5f5; color: #333; }

  .success {
    display: none;
    align-items: center;
    gap: 8px;
    background: #EAF3DE;
    border: 1px solid #97C459;
    border-radius: 9px;
    padding: 10px 14px;
    font-size: 13px;
    font-weight: 500;
    color: #27500A;
  }

  /* Responsive */
  @media (max-width: 480px) {
    body { padding: 1rem; align-items: flex-start; padding-top: 2rem; }
    .grid2 { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<div class="card">
  <div class="card-top">
    <div class="card-top-icon"><i class="ti ti-user-circle"></i></div>
    <h1>Create your profile</h1>
    <p>Fill in your details to get started</p>
    <div class="steps">
      <div class="step-dot active"></div>
      <div class="step-dot"></div>
      <div class="step-dot"></div>
    </div>
  </div>
<form action="" method="post">
  <div class="card-body">
    <div class="field" id="f-name">
      <label for="i-name"><i class="ti ti-user"></i> Full name <span class="req">*</span></label>
      <div class="input-wrap">
        <i class="ti ti-user"></i>
        <input type="text" id="i-name" value="<?= $data["name"] ?>"  name="name" autocomplete="name"/>
      </div>
      <span class="errmsg"><i class="ti ti-alert-circle" style="font-size:13px"></i> Please enter your full name</span>
    </div>

    <div class="field" id="f-email">
      <label for="i-email"><i class="ti ti-mail"></i> Email address <span class="req">*</span></label>
      <div class="input-wrap">
        <i class="ti ti-mail"></i>
        <input type="email" id="i-email"value="<?= $data["email"] ?>"  name="email" autocomplete="email"/>
      </div>
      <span class="errmsg"><i class="ti ti-alert-circle" style="font-size:13px"></i> Please enter a valid email address</span>
    </div>

    <div class="grid2">
      <div class="field" id="f-age">
        <label for="i-age"><i class="ti ti-calendar"></i> Age <span class="req">*</span></label>
        <div class="input-wrap">
          <i class="ti ti-calendar"></i>
          <input type="number" id="i-age" name="age" value="<?= $data["age"] ?>" min="1" max="120"/>
        </div>
        <span class="errmsg"><i class="ti ti-alert-circle" style="font-size:13px"></i> Enter age between 1–120</span>
      </div>
      <div class="field" id="f-contact">
        <label for="i-contact"><i class="ti ti-phone"></i> Contact <span class="req">*</span></label>
        <div class="input-wrap">
          <i class="ti ti-phone"></i>
          <input type="tel" id="i-contact" name ="contact" value="<?= $data["contact"] ?>" autocomplete="tel"/>
        </div>
        <span class="errmsg"><i class="ti ti-alert-circle" style="font-size:13px"></i> Enter a valid number</span>
      </div>
    </div>
  </div>

  <div class="card-footer">
    <div class="divider"></div>
    <div class="success" id="success">
      <i class="ti ti-circle-check" style="font-size:18px"></i> Profile created successfully!
    </div>
    <button name = "submit"class="btn-primary" onclick="submitForm()">
      <i class="ti ti-send"></i> UPDATED 
    </button>
    <button class="btn-secondary" onclick="resetForm()">Clear all fields</button>
  </div>
</div>
</form>     
<!-- <script>
  function validate(id, fn) {
    const field = document.getElementById('f-' + id);
    const value = document.getElementById('i-' + id).value.trim();
    const ok = fn(value);
    field.classList.toggle('err', !ok);
    return ok;
  }

  function submitForm() {
    const n = validate('name',    v => v.length >= 2);
    const e = validate('email',   v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v));
    const a = validate('age',     v => v !== '' && +v >= 1 && +v <= 120);
    const c = validate('contact', v => /^[\d\s\+\-\(\)]{7,15}$/.test(v));

    const s = document.getElementById('success');
    if (n && e && a && c) {
      s.style.display = 'flex';
      setTimeout(() => { s.style.display = 'none'; }, 3500);
    }
  }

  function resetForm() {
    ['name', 'email', 'age', 'contact'].forEach(id => {
      document.getElementById('i-' + id).value = '';
      document.getElementById('f-' + id).classList.remove('err');
    });
    document.getElementById('success').style.display = 'none';
  }
</script> -->
</body>
</html>
