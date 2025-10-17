<?php if(isset($error)): ?>
<p><?=$error?></p>
<?php else: ?>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th width="300px">Joke</th>
        <th width="200px">Date</th>
        <th width="150px">Image</th>
        <th width="100px">Action</th>
    </tr>
    <?php foreach($jokes as $joke): ?>
    <tr>
        <td><?=htmlspecialchars($joke['joketext'] ?? '', ENT_QUOTES, 'UTF-8')?></td>
        <td>
            <?php $display_date = isset($joke['jokedate']) ? date("D d M Y", strtotime($joke['jokedate'])) : ''; ?>
            <?=htmlspecialchars($display_date, ENT_QUOTES, 'UTF-8')?>
        </td>
        <td>
            <?php if (!empty($joke['jokepic'])): ?>
                <img height="100px" src="jokepic/<?=htmlspecialchars($joke['jokepic'], ENT_QUOTES, 'UTF-8'); ?>" />
            <?php endif; ?>
        </td>
        <td>
            <form action="deletejoke.php" method="post">
                <input type="hidden" name="id" value="<?= $joke['id'] ?? '' ?>">
                <input type="submit" value="Delete">
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>