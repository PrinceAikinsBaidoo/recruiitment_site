<?php
ini_set('display_startup_errors', 1);
ini_set('display_errors', 1);
error_reporting(-1);
//Initialize the session
session_start();
//Check if user is logged in, if not then redirect to login page
if (!isset($_SESSION["LOGIN"]) || $_SESSION["LOGIN"] !== 'true') {
    header('Location: /api/applicants/frontend/login.php');
    die();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./styles/homepage.css">
    <title>Document</title>
</head>
<body>
    <header>
        <div id="logo">
            <a href="">LOGO</a>
        </div>
        <div id="status">
            Account Status : <span><?php isset($_SESSION['status']); echo $_SESSION['status']; ?></span>
        </div>
        <div id="links">
            <div class="link">
                <a href="/api/applicants/toggleStatus.php?id=<?php echo $_SESSION['applicant_id']; ?>">toggleAccountStatus</a>   
            </div>
            <div class="link">
                <a href="">Upload CV</a>
            </div>
            <div class="link">
                <a href="">Jobs Applied</a>
            </div>
            <div class="link">
                <a href="/api/applicants/logout.php">Logout</a>
            </div>
        </div>
    </header>
    <article id="article"></article>

        <script>
        fetch("/api/applicants/get_jobs.php", {
            method: 'GET',
        })
        .then((res) => {
            return res.json();
        })
        .then((data) => {
            const article = document.querySelector('#article');
            if (!data.data) return;
            data.data.forEach(element => {
                const _data = `
                    <tile>
                        <p class="company_name">Company Name</p>
                        <p class="job_name">${element.job_name}</p>
                        <p class="discription">${element.discription}</p>
                        <div class="combined">
                            <button class="btn">More Info</button>
                            <button type="button" class="btn apply-btn" data-company-id="${element.company_id}">Apply</button>
                        </div>
                    </tile>
                `;
                article.innerHTML += _data;
            });
            document.querySelectorAll('.apply-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const companyId = btn.getAttribute('data-company-id');
                    fetch('/api/applicants/job_apply.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            applicant_id: <?php echo (int) $_SESSION['applicant_id']; ?>,
                            company_id: parseInt(companyId, 10)
                        })
                    }).then(r => {
                        if (r.status === 201) alert('Application submitted');
                        else alert('Could not apply (check login / duplicate application)');
                    }).catch(() => alert('Network error'));
                });
            });
        })
    </script>
    
</body>
</html>