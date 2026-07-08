<?php
include "connection.php"
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>User Management</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css"/>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: #f0f4f8;
    min-height: 100vh;
    padding: 2rem;
    color: #1a1a1a;
  }

  /* Page header */
  .page-header { margin-bottom: 1.5rem; display: flex; align-items: center; gap: 12px; }
  .page-header-icon { width: 42px; height: 42px; background: #185FA5; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; }
  .page-title { font-size: 20px; font-weight: 600; color: #1a1a1a; }
  .page-sub { font-size: 13px; color: #888; margin-top: 2px; }

  /* Stats */
  .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 1.5rem; }
  .stat-card { background: #fff; border-radius: 12px; border: 1px solid #eee; padding: 14px 16px; display: flex; align-items: center; gap: 12px; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
  .stat-icon { width: 38px; height: 38px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
  .si-blue   { background: #E6F1FB; color: #185FA5; }
  .si-teal   { background: #E1F5EE; color: #0F6E56; }
  .si-amber  { background: #FAEEDA; color: #854F0B; }
  .stat-val  { font-size: 22px; font-weight: 600; color: #1a1a1a; line-height: 1; }
  .stat-lbl  { font-size: 12px; color: #888; margin-top: 3px; }

  /* Card */
  .card { background: #fff; border-radius: 14px; border: 1px solid #eee; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }

  /* Toolbar */
  .toolbar { display: flex; align-items: center; justify-content: space-between; padding: 14px 18px; border-bottom: 1px solid #f0f0f0; }
  .toolbar-left { display: flex; align-items: center; gap: 10px; }
  .tbl-label { font-size: 14px; font-weight: 600; color: #1a1a1a; }
  .count-pill { font-size: 11px; background: #f4f5f7; color: #666; border: 1px solid #e8e8e8; border-radius: 99px; padding: 2px 9px; font-weight: 500; }

  .srch { position: relative; }
  .srch i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 15px; color: #bbb; pointer-events: none; }
  .srch input { height: 34px; border-radius: 8px; border: 1px solid #e0e0e0; background: #fafafa; color: #1a1a1a; font-size: 13px; padding: 0 10px 0 32px; outline: none; width: 230px; transition: all 0.15s; font-family: inherit; }
  .srch input:focus { border-color: #185FA5; box-shadow: 0 0 0 3px rgba(24,95,165,0.1); background: #fff; }
  .srch input::placeholder { color: #ccc; }

  .btn-add { height: 34px; background: #185FA5; color: #fff; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; padding: 0 14px; display: flex; align-items: center; gap: 6px; transition: background 0.15s; font-family: inherit; }
  .btn-add:hover { background: #0C447C; }

  /* Table */
  .tbl-scroll { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; table-layout: fixed; min-width: 620px; }
  thead tr { background: #fafafa; }
  th { font-size: 11px; font-weight: 600; color: #aaa; text-align: left; padding: 10px 16px; border-bottom: 1px solid #f0f0f0; letter-spacing: 0.05em; text-transform: uppercase; white-space: nowrap; }
  .c0 { width: 72px; }
  .c1 { width: 160px; }
  .c2 { width: 195px; }
  .c3 { width: 60px; }
  .c4 { width: 140px; }
  .c5 { width: 115px; text-align: center; }

  td { font-size: 13px; color: #333; padding: 12px 16px; border-bottom: 1px solid #f5f5f5; vertical-align: middle; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  tbody tr:last-child td { border-bottom: none; }
  tbody tr:hover { background: #fafcff; }

  .id-pill { display: inline-flex; align-items: center; background: #f4f5f7; border: 1px solid #e8e8e8; border-radius: 6px; padding: 2px 8px; font-size: 11px; font-weight: 600; color: #888; font-family: monospace; }
  .nm-cell { display: flex; align-items: center; gap: 9px; }
  .av { width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; flex-shrink: 0; }
  .a0 { background: #E6F1FB; color: #0C447C; }
  .a1 { background: #E1F5EE; color: #085041; }
  .a2 { background: #EEEDFE; color: #3C3489; }
  .a3 { background: #FAEEDA; color: #633806; }
  .a4 { background: #FAECE7; color: #712B13; }
  .a5 { background: #EAF3DE; color: #27500A; }
  .nm-name { font-weight: 500; color: #1a1a1a; }
  .email-td { font-size: 12.5px; color: #888; }
  .age-badge { display: inline-block; background: #f4f5f7; border-radius: 6px; padding: 2px 9px; font-size: 12px; font-weight: 500; color: #444; }
  .contact-td { font-size: 12.5px; color: #666; }

  .acts { display: flex; align-items: center; justify-content: center; gap: 5px; }
  .ab { width: 29px; height: 29px; border-radius: 7px; border: 1px solid #e8e8e8; background: transparent; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 15px; transition: all 0.12s; }
  .ab-v { color: #185FA5; } .ab-v:hover { background: #E6F1FB; border-color: #85B7EB; }
  .ab-e { color: #854F0B; } .ab-e:hover { background: #FAEEDA; border-color: #EF9F27; }
  .ab-d { color: #A32D2D; } .ab-d:hover { background: #FCEBEB; border-color: #F09595; }

  /* Footer */
  .foot { display: flex; align-items: center; justify-content: space-between; padding: 11px 18px; background: #fafafa; border-top: 1px solid #f0f0f0; }
  .foot-txt { font-size: 12px; color: #aaa; }
  .pag { display: flex; gap: 4px; }
  .pb { width: 28px; height: 28px; border-radius: 7px; border: 1px solid #e8e8e8; background: #fff; color: #666; font-size: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.12s; font-family: inherit; }
  .pb:hover { background: #f0f4f8; }
  .pb.on { background: #185FA5; color: #fff; border-color: #185FA5; }

  .no-data td { text-align: center; padding: 2.5rem; color: #bbb; font-size: 13px; }

  @media (max-width: 600px) {
    body { padding: 1rem; }
    .stats-row { grid-template-columns: 1fr; }
    .srch input { width: 160px; }
  }
</style>
</head>
<body>

<div class="page-header">
  <div class="page-header-icon"><i class="ti ti-users"></i></div>
  <div>
    <div class="page-title">User management</div>
    <div class="page-sub">View, edit and manage all registered users</div>
  </div>
</div>

<div class="stats-row">
  <div class="stat-card">
    <div class="stat-icon si-blue"><i class="ti ti-users"></i></div>
    <div><div class="stat-val" id="s-total">8</div><div class="stat-lbl">Total users</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon si-teal"><i class="ti ti-user-check"></i></div>
    <div><div class="stat-val" id="s-active">6</div><div class="stat-lbl">Active users</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon si-amber"><i class="ti ti-calendar-stats"></i></div>
    <div><div class="stat-val" id="s-avg">28</div><div class="stat-lbl">Average age</div></div>
  </div>
</div>

<div class="card">
  <div class="toolbar">
    <div class="toolbar-left">
      <span class="tbl-label">All users</span>
      <span class="count-pill" id="count-pill">8 records</span>
    </div>
    <div style="display:flex;gap:8px;align-items:center">
      <div class="srch">
        <i class="ti ti-search"></i>
        <input id="sinp" type="text" placeholder="Search name, email, contact..." oninput="ft()"/>
      </div>
      <button class="btn-add" onclick="addUser()"><i class="ti ti-user-plus"></i> Add user</button>
    </div>
  </div>

  <div class="tbl-scroll">
    <table>
      <thead>
        <tr>
          <th class="c0">ID</th>
          <th class="c1">Name</th>
          <th class="c2">Email</th>
          <th class="c3">Age</th>
          <th class="c4">Contact</th>
          <th class="c5">Actions</th>
        </tr>
      </thead>
      <tbody id="tbody">
        <?php 
        $q= "SELECT * FROM student";
        $res =mysqli_query($conn,$q);
        while($data = mysqli_fetch_assoc($res)){
            ?>
            
        <tr>
        <td><?= $data["id"] ?></td>
        <td><?= $data["name"] ?></td>
        <td><?= $data["email"] ?></td>
        <td><?= $data["age"] ?> </td>
        <td><?= $data["contact"] ?></td>
        <td><div class="acts">
          <button class="ab ab-v" title="View user" onclick="vw('${r.id}')"><i class="ti ti-eye"></i></button>
          <a href="update.php?id=<?= $data["id"] ?>" class="ab ab-e" title="Edit user" onclick="ed('${r.id}')"><i class="ti ti-edit"></i></a>
          <a href="delet.php?id=<?= $data["id"] ?>" class="ab ab-d" title="Delete user" onclick=" return confirm('Are you sure you want to delete this data ')"><i class="ti ti-trash"></i></a>
        </div></td>
      </tr>
      <?php
        }
        ?>
      </tbody>
    </table>
  </div>

  <div class="foot">
    <span class="foot-txt" id="ftxt">Showing 8 of 8 users</span>
    <div class="pag">
      <button class="pb" aria-label="Previous"><i class="ti ti-chevron-left" style="font-size:13px"></i></button>
      <button class="pb on">1</button>
      <button class="pb">2</button>
      <button class="pb">3</button>
      <button class="pb" aria-label="Next"><i class="ti ti-chevron-right" style="font-size:13px"></i></button>
    </div>
  </div>
</div>

<!-- <script>
  const avCls = ['a0','a1','a2','a3','a4','a5'];
  let rows = [
    {id:'001', name:'Ali Hassan',       email:'ali@example.com',    age:28, contact:'0300-1234567'},
    {id:'002', name:'Sara Ahmed',        email:'sara@gmail.com',     age:24, contact:'0311-9876543'},
    {id:'003', name:'Bilal Khan',        email:'bilal@outlook.com',  age:32, contact:'0321-4567890'},
    {id:'004', name:'Mariam Siddiqui',   email:'mariam@yahoo.com',   age:27, contact:'0333-2345678'},
    {id:'005', name:'Usman Raza',        email:'usman@webmail.com',  age:35, contact:'0345-6789012'},
    {id:'006', name:'Aisha Noor',        email:'aisha@mail.com',     age:22, contact:'0312-3456789'},
    {id:'007', name:'Hamza Sheikh',      email:'hamza@example.com',  age:30, contact:'0323-8901234'},
    {id:'008', name:'Zara Malik',        email:'zara@email.com',     age:26, contact:'0344-5678901'},
  ];
  let nxt = 9;

  function ini(n) { return n.split(' ').map(w=>w[0]).join('').slice(0,2).toUpperCase(); }

  function updateStats() {
    document.getElementById('s-total').textContent = rows.length;
    document.getElementById('s-active').textContent = Math.round(rows.length * 0.75);
    const avg = rows.length ? Math.round(rows.reduce((s,r)=>s+r.age,0)/rows.length) : 0;
    document.getElementById('s-avg').textContent = avg;
  }

  function render(data) {
    const tb = document.getElementById('tbody');
    document.getElementById('count-pill').textContent = rows.length + ' records';
    document.getElementById('ftxt').textContent = `Showing ${data.length} of ${rows.length} users`;
    if (!data.length) {
      tb.innerHTML = '<tr class="no-data"><td colspan="6"><i class="ti ti-mood-empty" style="font-size:22px;display:block;margin:0 auto 8px;color:#ddd"></i>No users found</td></tr>';
      return;
    }
    tb.innerHTML = data.map((r,i) => `
      <.join('');
    updateStats();
  }

  function ft() {
    const q = document.getElementById('sinp').value.toLowerCase();
    render(rows.filter(r =>
      r.name.toLowerCase().includes(q) ||
      r.email.toLowerCase().includes(q) ||
      r.contact.includes(q) ||
      r.id.includes(q)
    ));
  }

  function vw(id) {
    const r = rows.find(r => r.id === id);
    if (r) alert(`User Details\n\nID     : #${r.id}\nName   : ${r.name}\nEmail  : ${r.email}\nAge    : ${r.age}\nContact: ${r.contact}`);
  }

  function ed(id) {
    const r = rows.find(r => r.id === id);
    if (!r) return;
    const n = prompt('Name:', r.name);       if (n === null) return;
    const e = prompt('Email:', r.email);     if (e === null) return;
    const a = prompt('Age:', r.age);         if (a === null) return;
    const c = prompt('Contact:', r.contact); if (c === null) return;
    r.name = n || r.name;
    r.email = e || r.email;
    r.age = parseInt(a) || r.age;
    r.contact = c || r.contact;
    ft();
  }

  function dl(id) {
    if (!confirm('Delete this user? This action cannot be undone.')) return;
    rows = rows.filter(r => r.id !== id);
    ft();
  }

  function addUser() {
    const n = prompt('Full name:');         if (!n) return;
    const e = prompt('Email address:');     if (!e) return;
    const a = prompt('Age:');               if (!a) return;
    const c = prompt('Contact number:');    if (!c) return;
    rows.push({ id: String(nxt).padStart(3,'0'), name: n, email: e, age: parseInt(a)||0, contact: c });
    nxt++;
    ft();
  }

  render(rows);
</script> -->
</body>
</html>
