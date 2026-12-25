<svg style="display: none;">
    <symbol id="minus" viewBox="0 0 32 32">
        <!--icon Minus-->
        <g>
            <path d="M20,17h-8c-0.5522461,0-1-0.4472656-1-1s0.4477539-1,1-1h8c0.5522461,0,1,0.4472656,1,1S20.5522461,17,20,17z" />
        </g>
        <g>
            <path d="M24.71875,29H7.28125C4.9204102,29,3,27.0791016,3,24.71875V7.28125C3,4.9208984,4.9204102,3,7.28125,3h17.4375    C27.0795898,3,29,4.9208984,29,7.28125v17.4375C29,27.0791016,27.0795898,29,24.71875,29z M7.28125,5    C6.0234375,5,5,6.0234375,5,7.28125v17.4375C5,25.9765625,6.0234375,27,7.28125,27h17.4375    C25.9765625,27,27,25.9765625,27,24.71875V7.28125C27,6.0234375,25.9765625,5,24.71875,5H7.28125z" />
        </g>
    </symbol>
</svg>
<svg style="display: none;">
    <symbol id="plus" viewBox="0 0 96 96">
        <!--icon Plus-->
        <g>
            <path d="M80,4H16C9.37,4,4,9.37,4,16v64c0,6.63,5.37,12,12,12h64c6.63,0,12-5.37,12-12V16C92,9.37,86.63,4,80,4z M84,80  c0,2.21-1.79,4-4,4H16c-2.21,0-4-1.79-4-4V16c0-2.21,1.79-4,4-4h64c2.21,0,4,1.79,4,4V80z" />
            <path d="M64,44H52V32c0-2.209-1.791-4-4-4s-4,1.791-4,4v12H32c-2.209,0-4,1.791-4,4s1.791,4,4,4h12v12c0,2.209,1.791,4,4,4  s4-1.791,4-4V52h12c2.209,0,4-1.791,4-4S66.209,44,64,44z" />
        </g>
    </symbol>
</svg>
<svg style="display:none;">
    <!--icon Help-->
    <symbol id="help" viewBox="0 0 24 24">
        <g>
            <path d="M0 0h24v24H0z" fill="none" />
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z" />
        </g>
    </symbol>
</svg>

<div class="main-container">

    <h1 class="title">Vyúčtování kauce</h1>

    <form method="POST" class="form calculation-form" name="deposit" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>">

        <?php require_once APP . "/views/Includes/common_calc_data.php"; ?>

        <!--Nájemní smlouva-->
        <div class="form-contract-group">
            <h2 class="calculation-title">IV. Nájemní smlouva</h2>

            <div class="date">
                <label for="contractStartDate" class="label_text">Datum uzavření nájemní smlouvy*</label><br />
                <input type="date" name="contractStartDate" class="field-start-date" id="contractStartDate" value="<?= htmlspecialchars((string) ($data['contractStartDate'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="date">
                <label for="contractFinishDate" class="label_text">Datum ukončení nájemní smlouvy*</label><br />
                <input type="date" name="contractFinishDate" class="field-finish-date" id="contractFinishDate" value="<?= htmlspecialchars((string) ($data['contractFinishDate'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="origins">
                <label class="label_text">Důvod ukončení nájmu </label>
                <select name="rentFinishReason" class="select-list-rent_finish_reason" id="load_php_rent_finish_reason" style="width: 33%">
                    <option value="<?= htmlspecialchars((string) ($data['rentFinishReason'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) ($data['rentFinishReason'] ?? ''), ENT_QUOTES, 'UTF-8') ?></option>
                </select>
            </div>
        </div>
        <!--End Nájemní smlouva-->

        <!--Položky vyúčtování-->
        <div class="form-deposit-items-group">
            <h2 class="calculation-title">V. Položky vyúčtování </h2>

            <div class="add_input_fields_deposit_items">
                <?php for ($i = 0; $i < max(1, count($data['depositItems'] ?? [])); $i++): ?>
                    <?php
                    $number = $i + 1;
                    $item = $data['depositItems'][$i] ?? '';
                    // Same rule as in deposit-items.js: a period for these items, a description for the others
                    $hasPeriod = (bool) preg_match('/^(přeplatek|nedoplatek)/iu', $item);
                    ?>
                    <div class="add_deposit_added_field<?= $i === 0 ? ' first-field-deposit' : '' ?>" id="<?= $number ?>">
                        <select name="depositItems[]" class="select-list-deposit" id="load_php_deposit_items<?= $number ?>" style="width: 55%">
                            <option value="<?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></option>
                        </select>
                        <input type="number" class="right-field" name="depositItemsPrice[]" id="deposit_items_price<?= $number ?>" step="any" placeholder="Zadejte částku" value="<?= htmlspecialchars((string) ($data['depositItemsPrice'][$i] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                        <?php if($i > 0): ?>
                            <a href="#" class="remove_field">
                                <svg class="icon_minus">
                                    <use xlink: href="#minus"></use>
                                </svg>
                                <span class="icon_title">Odebrat</span>
                            </a>
                        <?php endif; ?>
                    </div>
                    <!-- /.add_deposit_added_field -->

                    <div class="deposit_append" id="deposit_append<?= $number ?>">
                        <?php if($item !== ''): ?>
                            <div class="dates_append"<?= $hasPeriod ? '' : ' style="display: none"' ?>>
                                <label class="label_text">za období</label>
                                <input type="date" name="itemsStartDate[]" class="field-deposit" id="itemsStartDate<?= $number ?>" value="<?= htmlspecialchars((string) ($data['itemsStartDate'][$i] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                                <input type="date" name="itemsFinishDate[]" class="field-deposit" id="itemsFinishDate<?= $number ?>" value="<?= htmlspecialchars((string) ($data['itemsFinishDate'][$i] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                            </div>
                            <div class="description_append"<?= $hasPeriod ? ' style="display: none"' : '' ?>>
                                <label class="label_text">Popis</label>
                                <input type="text" name="damageDesc[]" class="description_field" id="damageDesc<?= $number ?>" value="<?= htmlspecialchars((string) ($data['damageDesc'][$i] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Zadejte popis" />
                            </div>
                            <div class="border"></div>
                        <?php endif; ?>
                    </div>
                    <!-- /.deposit_append-->
                <?php endfor; ?>
            </div>
            <!-- /.add_input_fields_deposit_items -->

            <a href="#" class="add_input_fields_deposit_items_button" style="display: none;">
                <svg class="icon_plus">
                    <use xlink: href="#plus"></use>
                </svg>
                <span class="icon_title">Přidat řádek</span>
            </a>
        </div>
        <!--End Položky vyúčtování-->

        <!--Kauce-->
        <div class="form-deposit-payed-group">
            <h2 class="calculation-title">VI. Složená kauce</h2>

            <div class="zalohy_deposit">
                <div class="zalohy_deposit_label">
                    <label for="deposit" class="label_text">Kauce složená při podpisu smlouvy*</label>
                </div>
                <input type="number" class="field field-ceny-deposit" id="deposit" name="deposit" step="any" placeholder="Zadejte částku" value="<?= htmlspecialchars((string) ($data['deposit'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
            </div>
        </div>
        <!--End Kauce-->

        <!--Validation errors-->
        <div class="errors_field">

        </div>
        <!--End Validation errors-->

        <!--Buttons-->
        <div class="submit_button_div">
            <input type="submit" class="form-btn btn-submit btn-calc-submit" id="btn_submit" value="<?= $isEdit ? 'Uložit změny' : 'Spočítat' ?>" />
            <?php if($isEdit): ?>
                <a class="form-btn btn-reset" href="/settlements/<?= $settlementId ?>?type=<?= $formType ?>">Zpět</a>
            <?php else: ?>
                <input type="button" class="form-btn btn-reset" id="btn_clear" value="Vymazat" />
            <?php endif; ?>
        </div>
        <!--End Buttons-->

        <input type="hidden" name="formType" value="<?= $formType ?>">
        <?= $tokenInput ?>
    </form>
</div>
