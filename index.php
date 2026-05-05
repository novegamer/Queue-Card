<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบคิวของ LEGENDs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="control-panel">
        <h2>LEGENDs Queue WOE GL</h2>
        <!-- <div>
            <strong>🔄 ระบบจัดการคิว</strong><br>
            <small>ย้ายลำดับผู้รับของไปท้ายแถวตามจำนวนเล่ม</small>
        </div>
        <button class="btn-rotate" onclick="rotateQueue()">สลับคิว & ดาวน์โหลด JSON</button> -->
    </div>

    <div class="inventory-grid">
        <div class="inv-card">
            <span style="color:#7f8c8d; font-size: 0.8rem;">📔 สมุดทั้งหมด</span>
            <span class="inv-value" id="sum-books">0</span>
        </div>
        <div class="inv-card">
            <span style="color:#7f8c8d; font-size: 0.8rem;">⚪ ขนนกขาวทั้งหมด</span>
            <span class="inv-value" id="sum-white">0</span>
        </div>
        <div class="inv-card">
            <span style="color:#7f8c8d; font-size: 0.8rem;">⚫ ขนนกดำทั้งหมด</span>
            <span class="inv-value" id="sum-black">0</span>
        </div>
    </div>

    <h2>📋 ผู้ได้รับรางวัลรอบนี้  ( รอบ 05<?= date("/m/Y")?> ) เปิดหน้า All แล้วดึงได้ตามตารางเลย</h2>
    <div class="table-container">
        <table id="main-table">
            <thead>
                <tr>
                    <th>ลำดับ</th>
                    <th>ชื่อผู้เล่น</th>
                    <th class="head-book">สมุด<br><span class="item-count">(1 เล่ม)</span></th>
                    <th class="head-white">ขนนกขาว<br><span id="header-white-count" class="item-count"></span></th>
                    <th class="head-black">ขนนกดำ<br><span id="header-black-count" class="item-count"></span></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <div class="lucky-draw-box">
        <strong style="color: #9e7e00;">🎁 ของรางวัลคงเหลือ (Lucky Draw สุ่มก่อนเริ่มกิจกรรม GL WOE)</strong>
        <div id="lucky-draw-content" style="margin-top:10px; font-size: 0.9rem; line-height: 1.6;"></div>
    </div>

    <h2>⏳ คิวถัดไป</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="background:#95a5a6">คิว</th>
                    <th style="background:#95a5a6">ชื่อผู้เล่น</th>
                    <th style="background:#95a5a6">สถานะ</th>
                </tr>
            </thead>
            <tbody id="next-table-body"></tbody>
        </table>
    </div>    
    <div class="control-panel">
        <h2>สำหรับใช้ในการจัดแบ่งคิวของกิล LEGENDs ไม่อนุญาติให้นำไปใช้ภายนอกโดยไม่ได้รับอนุญาติ 😺<br>Writing by Nove</h2>
        <!-- <div>
            <strong>🔄 ระบบจัดการคิว</strong><br>
            <small>ย้ายลำดับผู้รับของไปท้ายแถวตามจำนวนเล่ม</small>
        </div>
        <button class="btn-rotate" onclick="rotateQueue()">สลับคิว & โหลด JSON</button> -->
    </div>
</div>

<script>
    const TOTAL_BOOKS = 12; 
    const TOTAL_WHITE = 49;
    const TOTAL_BLACK = 33;
    const ROWS_PER_PAGE = 4;
    let currentUsers = [];

    const whitePer = Math.floor(TOTAL_WHITE / TOTAL_BOOKS);
    const blackPer = Math.floor(TOTAL_BLACK / TOTAL_BOOKS);

    document.getElementById('sum-books').innerText = TOTAL_BOOKS + " เล่ม";
    document.getElementById('sum-white').innerText = TOTAL_WHITE + " ชิ้น";
    document.getElementById('sum-black').innerText = TOTAL_BLACK + " ชิ้น";
    document.getElementById('header-white-count').innerText = `(คนละ ${whitePer})`;
    document.getElementById('header-black-count').innerText = `(คนละ ${blackPer})`;

    function formatPos(index) {
        const p = Math.floor(index / ROWS_PER_PAGE) + 1;
        const r = (index % ROWS_PER_PAGE) + 1;
        return `หน้า ${p} แถว ${r}`;
    }

    async function render() {
        try {
            const res = await fetch('data.json');
            currentUsers = await res.json();
            
            const remW = TOTAL_WHITE % TOTAL_BOOKS;
            const remB = TOTAL_BLACK % TOTAL_BOOKS;
            const W_ST = TOTAL_BOOKS;
            const B_ST = TOTAL_BOOKS + TOTAL_WHITE;

            const main = document.querySelector('#main-table tbody');
            main.innerHTML = "";
            for (let i = 0; i < TOTAL_BOOKS; i++) {
                if (!currentUsers[i]) break;
                main.innerHTML += `<tr>
                    <td>${i+1}</td>
                    <td><strong>${currentUsers[i].name}</strong></td>
                    <td>เล่ม ${i+1}<br><small>${formatPos(i)}</small></td>
                    <td>${formatPos(W_ST+(i*whitePer))}<br>ถึง<br>${formatPos(W_ST+((i+1)*whitePer)-1)}</td>
                    <td>${formatPos(B_ST+(i*blackPer))}<br>ถึง<br>${formatPos(B_ST+((i+1)*blackPer)-1)}</td>
                </tr>`;
            }

            let lHtml = "";
            if (remW > 0) lHtml += `⚪ ขาวเหลือ: ${remW} (${formatPos(W_ST+(TOTAL_BOOKS*whitePer))} - ${formatPos(W_ST+TOTAL_WHITE-1)})<br>`;
            if (remB > 0) lHtml += `⚫ ดำเหลือ: ${remB} (${formatPos(B_ST+(TOTAL_BOOKS*blackPer))} - ${formatPos(B_ST+TOTAL_BLACK-1)})`;
            document.getElementById('lucky-draw-content').innerHTML = lHtml || "ไม่มีของค้าง";

            const next = document.getElementById('next-table-body');
            next.innerHTML = "";
            currentUsers.slice(TOTAL_BOOKS).forEach((u, idx) => {
                next.innerHTML += `<tr><td>${idx+1}</td><td>${u.name}</td><td><span class="status-badge">รอรอบถัดไป</span></td></tr>`;
            });
        } catch (e) { console.error("Data error"); }
    }

    function rotateQueue() {
        if (!currentUsers.length) return;
        const winners = currentUsers.slice(0, TOTAL_BOOKS);
        const newData = [...currentUsers.slice(TOTAL_BOOKS), ...winners];
        const blob = new Blob([JSON.stringify(newData, null, 2)], {type: "application/json"});
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url; a.download = "data.json"; a.click();
        currentUsers = newData; render();
    }
    render();
</script>
</body>
</html>