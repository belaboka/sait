<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="flex flex-col h-screen">
    <header class="bg-gray-800 text-gray-50 py-2">
        <div class="container mx-auto flex gap-x-6 items-center">
            <a href="" class="font-bold">navbar</a>
            <nav class="flex gap-x-4 text-sm">
                <a href="/" class="hover:text-orange-400">Post</a>
                <a href="/About.php" class="hover:text-orange-400">About</a>
            </nav>
        </div>
    </header>


    <main class="flex-grow py-6">
        <div class="container mx-auto grid grid-cols-[3fr_1fr] gap-x-6">
            <section class="grid gap-y-4">
                <?php foreach($posts->posts as $post): ?>

                <article class="border border-gray-200 p-4 rounded grid gap-y-2">
                    <a href="<?= $post->slug; ?>"  class="text-blue-400">
                        <h2 class="text-2xl"><?= $post->title; ?></h2>
                    </a>
                    <p><?= $post->content; ?></p>
                    <a href="<?= $post->slug; ?>"  class="text-blue-400 underline">Read more ...</a>
                </article>

                <?php endforeach; ?>
            </section>
            <aside>
                <h2 class="text-2xl font-bold">Recent Posts</h2>
                <div class="grid border border-gray-200 rounded">
                <?php foreach($posts->posts as $key => $post): ?>
                    <?php if($key == count($posts->posts)-1): ?>
                    <a href="<?= $post->slug; ?>" class="px-4 py-2 text-blue-400"><?= $post->title;?></a>
                <?php else: ?>
                    <a href="<?= $post->slug; ?>" class="px-4 py-2 border-b border-b-gray-200 text-blue-400"><?= $post->title;?></a>
                <?php endif; endforeach; ?>
                </div>
            </aside>
        </div>
    </main>


    <footer class="bg-gray-800 text-gray-50 py-2">
        <div class="container mx-auto text-center">
            &copy Copyright <?= date('Y') ?>
        </div>
    </footer>
</body>
</html>