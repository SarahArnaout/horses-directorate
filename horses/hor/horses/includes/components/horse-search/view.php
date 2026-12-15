<?php

// $horseSearchMode and $pdo are supplied by the authorized page.

$hsFields = horseSearchFields($horseSearchMode);

$hsLists = [
    'governorate_id' => ['governorates', 'name_ar'],
    'owner_id' => ['owners', 'arabic_name'],
    'breeder_id' => ['breeders', 'arabic_name'],
    'halter_id' => ['halters', 'arabic_name']
];

?>

<div class="horse-search-component" dir="rtl">

    <?php foreach ($hsFields as $hsKey => $hsLabel):

        $hsValue = horseSearchValue($hsKey);

        if (
            $hsKey === 'result' &&
            $hsValue === '' &&
            $horseSearchMode === 'registration'
        )
            $hsValue = horseSearchValue('lab_result');

        $hsOptions = horseSearchOptions($hsKey, $horseSearchMode);

        if (isset($hsLists[$hsKey])) {

            [$hsTable, $hsCol] = $hsLists[$hsKey];

            $hsOptions = $pdo->query(
                "SELECT id,$hsCol FROM $hsTable ORDER BY $hsCol"
            )->fetchAll(PDO::FETCH_KEY_PAIR);
        }

    ?>

        <label class="hs-field">

            <span><?= horseSearchEscape($hsLabel) ?></span>

            <?php if ($hsKey === 'without_lab'): ?>

                <input
                    type="checkbox"
                    name="without_lab"
                    value="1"
                    <?= $hsValue === '1' ? 'checked' : '' ?>
                >

            <?php elseif ($hsOptions || isset($hsLists[$hsKey])): ?>

                <select name="<?= horseSearchEscape($hsKey) ?>">

                    <option value="">الكل</option>

                    <?php foreach ($hsOptions as $hsId => $hsText): ?>

                        <option
                            value="<?= horseSearchEscape($hsId) ?>"
                            <?= (string) $hsId === $hsValue ? 'selected' : '' ?>
                        ><?= horseSearchEscape($hsText) ?></option>

                    <?php endforeach; ?>

                </select>

            <?php else: ?>

                <input
                    type="<?= in_array($hsKey, ['birth_from', 'birth_to'], true)
                        ? 'date'
                        : (in_array($hsKey, ['tattoo_from', 'tattoo_to'], true)
                            ? 'number'
                            : 'text') ?>"
                    name="<?= horseSearchEscape($hsKey) ?>"
                    value="<?= horseSearchEscape($hsValue) ?>"
                >

            <?php endif; ?>

        </label>

    <?php endforeach; ?>

</div>
