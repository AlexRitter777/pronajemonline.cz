<?php /** Items of deposit and summary settlements, rows are handled by deposit-items.js. Expects $data and $itemsSection (roman numeral). */ ?>
        <!--Položky vyúčtování-->
        <div class="form-deposit-items-group">
            <h2 class="calculation-title"><?= $itemsSection ?>. Položky vyúčtování</h2>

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
