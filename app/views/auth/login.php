

<div class="min-h-screen bg-neutral-100 flex flex-col justify-center items-center">
    <div class="p-8 bg-white rounded-lg shadow-md w-md space-y-5">
        <div class="space-y-2">
            <h1 class="text-2xl font-bold text-center">Login</h1>
            <p class="text-center">Login untuk melakukan peminjaman</p>
        </div>
        <form action="<?=BASEURL.'/auth/login'?>" method="POST">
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
            <button type="submit" class="block w-full bg-gray-500 text-white font-semibold py-2 rounded-sm">Login</button>
        </form>
        <p class="text-center  text-sm text-gray-500">Belum punya akun? <span class="font-medium cursor-pointer"><a href="<?=BASEURL."/auth/register"?>">Register</a></span></p>
    </div>
</div>