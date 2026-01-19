<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Philippine Holidays 2026</title>

<style>
    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        background: #ffffff;
        color: #000;
    }
    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 40px;
    }

    .top-bar h1 {
        margin: 0;
        font-size: 22px;
        letter-spacing: 1px;
    }

    #dateTime {
        font-size: 13px;
        text-align: right;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 40px;
        padding: 60px;
        max-width: 1200px;
        margin: auto;
    }

    .card {
        height: 380px;
        border-radius: 40px;
        border: 4px solid #000;
        background: var(--bg, #fff);
        display: flex;
        align-items: flex-end;
        padding: 20px;
        box-sizing: border-box;
    }

    .card h3 {
        margin: 0;
        font-size: 18px;
    }

    .card span {
        font-size: 14px;
    }

    footer {
        padding: 20px 60px 40px;
        font-size: 14px;
    }

    .times {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .creator {
        text-align: center;
        font-weight: bold;
    }

    @media (max-width: 900px) {
        .cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 500px) {
        .cards {
            grid-template-columns: 1fr;
        }
    }
    h3{
        color: white;

    }
    span{
        color: white;

    }
</style>
</head>

<body>

<header class="top-bar">
    <h1>PHILIPPINE HOLIDAYS 2026</h1>
    <div id="dateTime"></div>
</header>

<main class="cards">

    <div class="card" style="--bg:url('fworks.jpg') center/cover;">
        <div>
            <h3>New Year’s Day</h3>
            <span>January 1</span>
        </div>
    </div>

    <div class="card" style="--bg:url('ee.png') center/cover;">
        <div>
            <h3>Earth Day</h3>
            <span>April 22</span>
        </div>
    </div>

    <div class="card" style="--bg:url('ww.jpg') center/cover;">
        <div>
            <h3>International Labor Day </h3>
            <span> May 1</span>
        </div>
    </div>

    <div class="card" style="--bg:url('ch.jpg') center/cover;">
        <div>
            <h3>Christmas Day</h3>
            <span>December 25</span>
        </div>
    </div>

    <!-- pamp/ac -->

    <div class="card" style="--bg:url('hrpc.jpg') center/cover;">
        <div>
            <h3>Pampanga day</h3>
            <span>dec 11</span>
        </div>
    </div>

    <div class="card" style="--bg:url('holy.jpg') center/cover;">
        <div>
            <h3>Holy Week</h3>
            <span>April 2</span>
        </div>
    </div>

    <div class="card" style="--bg:url('apoo.jpg') center/cover;">
        <div>
            <h3>The Feast of Apung Mamacalulu </h3>
            <span>October 30</span>
        </div>
    </div>

    <div class="card" style="--bg:url('pi.jpg') center/cover;">
        <div>
            <h3>independence Day</h3>
            <span>June 12</span>
        </div>
    </div>

</main>

<footer>
    <div class="times">
        <div id="phTime"></div>
        <div id="usTime"></div>
        <div id="jpTime"></div>
    </div>
    <div class="creator">Created by: Lance Adrian Ang</div>
</footer>

<script>
    function updateDateTime() {
        document.getElementById("dateTime").innerText =
            new Date().toLocaleString("en-PH", {
                weekday: "short",
                year: "numeric",
                month: "short",
                day: "numeric",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit"
            });
    }

    function updateTimeZones() {
        const opt = { hour: "2-digit", minute: "2-digit", second: "2-digit" };

        document.getElementById("phTime").innerText =
            "Philippines: " +
            new Date().toLocaleTimeString("en-PH", { ...opt, timeZone: "Asia/Manila" });

        document.getElementById("usTime").innerText =
            "USA (New York): " +
            new Date().toLocaleTimeString("en-US", { ...opt, timeZone: "America/New_York" });

        document.getElementById("jpTime").innerText =
            "Japan: " +
            new Date().toLocaleTimeString("en-JP", { ...opt, timeZone: "Asia/Tokyo" });
    }

    updateDateTime();
    updateTimeZones();
    setInterval(() => {
        updateDateTime();
        updateTimeZones();
    }, 1000);
</script>

</body>
</html>
