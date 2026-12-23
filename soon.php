<?php include 'comman/header.php'; ?>

<style>
    .coming-soon {
        height: 100vh;
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                    url('assets/img/banner_2.jpeg') center/cover no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
        padding: 20px;
    }

    .coming-box {
        max-width: 700px;
        animation: fadeIn 1.5s ease-in-out;
    }

    .coming-title {
        font-size: 60px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .coming-text {
        font-size: 22px;
        margin-bottom: 40px;
        color: #eee;
    }

    .notify-btn {
        background: #007bff;
        padding: 12px 35px;
        color: #fff;
        font-size: 20px;
        border-radius: 50px;
        text-decoration: none;
        transition: 0.3s;
    }

    .notify-btn:hover {
        background: #0056b3;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="coming-soon">
    <div class="coming-box">
        <h1 class="coming-title text-white">🚧 Coming Soon</h1>
        <p class="coming-text">
            We're working hard to bring something amazing.  
            Stay tuned — it won’t take long!
        </p>

        <a href="index.php" class="notify-btn">
            Back to Home
        </a>

        <div class="mt-4">
            <p>Need help now?  
                <a href="contact.php" style="color: #0dcaf0; text-decoration: underline;">
                    Contact Us
                </a>
            </p>
        </div>
    </div>
</div>

<?php include 'comman/footer.php'; ?>
