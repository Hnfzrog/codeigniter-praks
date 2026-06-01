<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Diri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <div class="card shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                            <div>
                                <h1 class="display-6 fw-bold mb-2"><?= esc($nama) ?></h1>                            
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card h-100 border-0 bg-light-subtle">
                                    <div class="card-body">
                                        <div class="text-uppercase small text-body-secondary mb-1">Nama</div>
                                        <div class="fw-semibold"><?= esc($nama) ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100 border-0 bg-light-subtle">
                                    <div class="card-body">
                                        <div class="text-uppercase small text-body-secondary mb-1">NIM</div>
                                        <div class="fw-semibold"><?= esc($nim) ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100 border-0 bg-light-subtle">
                                    <div class="card-body">
                                        <div class="text-uppercase small text-body-secondary mb-1">Program Studi</div>
                                        <div class="fw-semibold"><?= esc($prodi) ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100 border-0 bg-light-subtle">
                                    <div class="card-body">
                                        <div class="text-uppercase small text-body-secondary mb-1">Kampus</div>
                                        <div class="fw-semibold"><?= esc($kampus) ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100 border-0 bg-light-subtle">
                                    <div class="card-body">
                                        <div class="text-uppercase small text-body-secondary mb-1">Email</div>
                                        <div class="fw-semibold"><?= esc($email) ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100 border-0 bg-light-subtle">
                                    <div class="card-body">
                                        <div class="text-uppercase small text-body-secondary mb-1">Hobi</div>
                                        <div class="fw-semibold"><?= esc($hobi) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>