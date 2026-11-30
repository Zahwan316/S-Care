<?php
    require __DIR__ . "/../../controller/login.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk · ERP Software</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
          colors: {
            canvas: '#F7F8FA',
            surface: '#FFFFFF',
            line: '#EAECEF',
            ink: '#111315',
            muted: '#6B7280',
            primary: '#111315',
            'on-primary': '#FFFFFF',
          },
        },
      },
    };
  </script>
  <style type="text/tailwindcss">
    @layer components {
      body { @apply bg-canvas font-sans text-sm text-ink antialiased; }
      .erp-login-label { @apply mb-1.5 block text-[12px] font-semibold; }
      .erp-login-input { @apply h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary; }
      .erp-login-button { @apply inline-flex h-10 w-full items-center justify-center rounded-lg bg-primary text-[13px] font-semibold text-on-primary transition-opacity hover:opacity-90; }
    }
  </style>
</head>
<body class="flex min-h-screen items-center justify-center px-5 py-10">
  <main class="w-full max-w-[400px]">
    <div class="mb-7 flex items-center justify-center gap-2.5">
      <span class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#111315]">
        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M12 3 4 7.5v9L12 21l8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>
        </svg>
      </span>
      <span class="text-[15px] font-bold tracking-[-0.01em]">S-CARE</span>
    </div>

    <section class="rounded-xl border border-line bg-surface px-7 py-8 shadow-sm">
      <h1 class="m-0 text-[22px] font-bold tracking-[-0.03em]">Masuk ke akun Anda</h1>
      <p class="mb-6 mt-1.5 text-[12.5px] text-muted">Silakan isi kredensial untuk melanjutkan.</p>

      <form action="" method="post">
        <div class="mb-4">
          <label class="erp-login-label" for="username">Username</label>
          <input class="erp-login-input" id="username" name="username" type="text" autocomplete="username" placeholder="Masukkan username" required>
        </div>
        <div class="mb-2">
          <label class="erp-login-label" for="password">Kata sandi</label>
          <input class="erp-login-input" id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
        </div>
        <div class='mb-6'>
            <h2 class='font-bold text-red-400'><?php if($ERROR_LOGIN_MESSAGE != ''){echo $ERROR_LOGIN_MESSAGE;} ?></h2>
        </div>
        <button class="erp-login-button" type="submit" name='submit_button'>Masuk</button>
      </form>
    </section>

    
  </main>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
