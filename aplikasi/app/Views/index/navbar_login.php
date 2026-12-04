
<main class="login-layout">

    <!-- =====================================
         PANEL BRANDING
    ====================================== -->
    <section class="login-showcase">

        <div class="login-showcase__top">
            <span class="login-showcase__eyebrow">
                PORTAL KERJA NUSAQU
            </span>
        </div>

        <div class="login-showcase__content">

            <div class="login-showcase__accent"></div>

            <h1>
                Selamat Datang Kembali
            </h1>

            <p>
                Selamat datang di Portal Kerja NusaQu.
                Silakan masuk untuk melanjutkan aktivitas
                dan mengakses layanan pekerjaan Anda.
            </p>

        </div>

        <div class="login-showcase__bottom">
            <span>Kerja NusaQu</span>
            <span>&copy; <?= date('Y') ?></span>
        </div>

    </section>


    <!-- =====================================
         PANEL FORM LOGIN
    ====================================== -->
    <section class="login-panel">

        <div class="login-card">

            <!-- JUDUL LOGIN -->
            <div class="login-card__heading">

                <span class="login-card__welcome">
                    SELAMAT DATANG
                </span>

                <h2>Masuk ke Akun</h2>

                <p>
                    Masukkan username atau NIP dan password
                    untuk melanjutkan.
                </p>

            </div>


            <!-- PESAN ERROR USERNAME -->
            <?php if (session()->get('error')) : ?>

                <div class="login-alert" role="alert">

                    <div class="login-alert__title">
                        Login Gagal!
                    </div>

                    <p>
                        <?= session()->get('error'); ?>
                    </p>

                </div>

            <?php endif; ?>


            <!-- PESAN ERROR PASSWORD -->
            <?php if (session()->get('errorpass')) : ?>

                <div class="login-alert" role="alert">

                    <div class="login-alert__title">
                        Login Gagal!
                    </div>

                    <p>
                        <?= session()->get('errorpass'); ?>
                    </p>

                </div>

            <?php endif; ?>


            <!-- =====================================
                 FORM LOGIN
            ====================================== -->
            <form
                class="login-form"
                action="<?= base_url('Cpanel/process'); ?>"
                method="post"
            >

                <!-- USERNAME -->
                <div class="login-field">

                    <label for="login-username">
                        Username / NIP
                    </label>

                    <input
                        type="text"
                        id="login-username"
                        name="email"
                        placeholder="Masukkan username atau NIP"
                        autocomplete="username"
                        required
                    >

                </div>


                <!-- PASSWORD -->
                <div class="login-field">

                    <label for="login-password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                </div>


                <!-- BUTTON LOGIN -->
                <button
                    type="submit"
                    class="login-submit"
                >
                    <span>Masuk ke Akun</span>
                    <span class="login-submit__arrow">&rarr;</span>
                </button>

            </form>


            <!-- FOOTER CARD -->
            <div class="login-card__footer">
                Portal Kerja NusaQu
            </div>

        </div>

    </section>

</main>
