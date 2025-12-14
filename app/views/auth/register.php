

<div class="min-h-screen bg-neutral-100 flex flex-col justify-center items-center">
    <div class="p-8 bg-white rounded-lg shadow-md w-md space-y-5">
        <div class="space-y-2">
            <h1 class="text-2xl font-bold text-center">Register</h1>
            <p class="text-center">Silahkan buat akun terlebih dahulu</p>
        </div>
        <form action="<?=BASEURL.'/auth/store'?>" method="POST">
            <div class="mb-4">
                <label for="">Nama</label>
                <input type="text" name="name" placeholder="Nama Anda" value="<?=isset($data['old']['name'])?$data['old']['name']:'' ?>" class="block px-2 w-full border border-gray-300 rounded-sm py-2">
                <?php if(isset($data['errors']['name'])):?>
                    <p class="text-xs text-red-500"><?=$data['errors']['name']?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="">Username</label>
                <input type="text" name="username" placeholder="username" value="<?=isset($data['old']['username'])?$data['old']['username']:'' ?>" class="block px-2 w-full border border-gray-300 rounded-sm py-2">
                <?php if(isset($data['errors']['username'])):?>
                    <p class="text-xs text-red-500"><?=$data['errors']['username']?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="">Password</label>
                <input type="password" name="password" placeholder="*********"  class="block px-2 w-full border border-gray-300 rounded-sm py-2">
                <?php if(isset($data['errors']['password'])):?>
                    <p class="text-xs text-red-500"><?=$data['errors']['password']?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="">Konfirmasi Password</label>
                <input type="password" name="confirm_password" placeholder="*********"  class="block px-2 w-full border border-gray-300 rounded-sm py-2">
                <?php if(isset($data['errors']['confirm_password'])):?>
                    <p class="text-xs text-red-500"><?=$data['errors']['confirm_password']?></p>
                <?php endif; ?>
            </div>
            <button type="submit" class="block w-full bg-gray-500 text-white font-semibold py-2 rounded-sm">Login</button>
        </form>
        <p class="text-center  text-sm text-gray-500">Sudah punya akun? <span class="font-medium cursor-pointer"><a href="<?=BASEURL."/auth"?>">Login</a></span></p>
    </div>
</div>