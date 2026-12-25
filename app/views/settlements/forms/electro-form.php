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
    <h1 class="title">Vyúčtování spotřeby elektřiny</h1>
    <form method="POST" class="form calculation-form" name="electro" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>">

        <?php require_once APP . "/views/Includes/common_calc_data.php"; ?>

        <!--Dodavatel elektřiny-->
        <div class="form-elsupplier-group">
            <h2 class="calculation-title">IV. Dodavatel elektřiny </h2>

            <label for="supplierName" class="label_text">Název dodavatele elektřiny</label>
            <?php if(is_user_logged_in()): ?>
            <div class="select-wrapper">
                <select name="supplierName" id="supplierName" class="field-1 select-elsupplier input-elsupplier-list" data-entity="elsupplier">
                    <option value="<?= htmlspecialchars((string) ($data['supplierName'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) ($data['supplierName'] ?? ''), ENT_QUOTES, 'UTF-8') ?></option>
                </select>
            </div>
            <?php else: ?>
                <input type="text" name="supplierName" id="supplierName" class="field-1" maxlength="75" autocomplete="on" value="<?= htmlspecialchars((string) ($data['supplierName'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"><br />
            <?php endif;?>
        </div>
        <!--End Dodavatel elektřiny-->

        <!--Období-->
        <div class="form-electricity-dates-group">
            <h2 class="calculation-title">V. Vyúčtování za období</h2>

            <div class="text-help">
                <h3 class="calculation-subtitle">Vyúčtování spotřeby elektřiny zpracováno za období:</h3>
                <div style="position: relative;">
                    <svg class="icon_help help-right-text" data-hint="#real-hint-2">
                        <use xlink: href="#help"></use>
                    </svg>
                    <div id="real-hint-2" class="real-hint">
                        <span>Zadejte období, za které chcete zpracovat vyúčtování.<br> Pokud je toto období shodné s obdobím uvedeným na faktuře za elektřinu, zadejte celkovou částku z faktury do pole „Jiné náklady“. Průměrnou cenu za kWh ani měsíční cenu nezadávejte.</span>
                    </div>
                </div>
            </div>
            <div class="date">
                <label for="rentStartDate" class="label_text">Počáteční datum vyúčtování*</label>
                <input type="date" name="rentStartDate" class="field-start-date" id="rentStartDate" value="<?= htmlspecialchars((string) ($data['rentStartDate'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="date">
                <label for="rentFinishDate" class="label_text">Konečné datum vyúčtování*</label>
                <input type="date" name="rentFinishDate" class="field-finish-date" id="rentFinishDate" value="<?= htmlspecialchars((string) ($data['rentFinishDate'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"><br />
            </div>
        </div>
        <!--End Období-->

        <!--Elektroměr-->
        <div class="form-electricity-meter-group">
            <h2 class="calculation-title">VI. Odečty elektroměru </h2>

            <label class="label_text text-help" id="label_text" style="position: relative;">
                <span>Zadejte počáteční a konečný stav v kWh *</span>
                <svg class="icon_help help-right-text" data-hint="#real-hint-3">
                    <use xlink: href="#help"></use>
                </svg>
                <div id="real-hint-3" class="real-hint">
                    <span>Použijte stav elektroměru z faktury za elektřinu nebo z předávacího protokolu.</span>
                </div>
            </label>

            <div class="meters-electro">
                <input type="number" class="field meter-electro-field" name="initialValueOne" id="initialValueOne" step="any" placeholder="Počáteční stav" value="<?= htmlspecialchars((string) ($data['initialValueOne'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                <input type="number" class="field meter-electro-field" name="endValueOne" id="endValueOne" step="any" placeholder="Konečný stav" value="<?= htmlspecialchars((string) ($data['endValueOne'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                <input type="text" class="field meter-electro-field" name="meterNumberOne" id="meterNumberOne" placeholder="Číslo elektroměru" value="<?= htmlspecialchars((string) ($data['meterNumberOne'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
            </div>

            <div class="text-help">
                <label class="label_text" id="label_text">Vyberte zdroj odečtu elektroměru z uvedených možností</label>
            </div>
            <div class="origins">
                <label class="label_text">Zdroj počátečního odečtu elektroměru </label>
                <select name="originMeterStart" class="select-list-origin-start" id="load_php_origin_start" style="width: 32.5%">
                    <option value="<?= htmlspecialchars((string) ($data['originMeterStart'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) ($data['originMeterStart'] ?? ''), ENT_QUOTES, 'UTF-8') ?></option>
                </select>
            </div>
            <div class="origins">
                <label class="label_text">Zdroj konečného odečtu elektroměru </label>
                <select name="originMeterEnd" class="select-list-origin-end" id="load_php_origin_end" style="width: 32.5%">
                    <option value="<?= htmlspecialchars((string) ($data['originMeterEnd'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) ($data['originMeterEnd'] ?? ''), ENT_QUOTES, 'UTF-8') ?></option>
                </select>
            </div>
        </div>
        <!--End Elektroměr-->

        <!--Ceny-->
        <div class="form-electricity-prices-group">
            <h2 class="calculation-title">VII. Ceny elektřiny </h2>

            <div class="text-help">
                <h3 class="calculation-subtitle">Zadejte průměrné jednotkové ceny podle faktury za elektřinu nebo ceníku, a to včetně DPH  </h3>
            </div>

            <div class="cena_electro">
                <label for="electroPriceKWh" class="label_text">Průměrná jednotková cena za kWh (s DPH)</label>
                <input type="number" class="field field-ceny-electro" id="electroPriceKWh" name="electroPriceKWh" step="any" placeholder="Zadejte cenu" value="<?= htmlspecialchars((string) ($data['electroPriceKWh'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
            </div>

            <div class="cena_electro">
                <label for="electroPriceMonth" class="label_text">Průměrná jednotková cena za měsíc (s DPH) </label>
                <input type="number" class="field field-ceny-electro" id="electroPriceMonth" name="electroPriceMonth" step="any" placeholder="Zadejte cenu" value="<?= htmlspecialchars((string) ($data['electroPriceMonth'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
            </div>

            <div class="cena_electro">
                <label for="electroPriceAdd" class="label_text text-help" style="position: relative;">Jiné náklady (volitelné)
                    <svg class="icon_help" data-hint="#real-hint-4">
                        <use xlink: href="#help"></use>
                    </svg>
                    <div id="real-hint-4" class="real-hint">
                        <span>Tady můžete zadat buď celkovou částku z faktury za elektřinu, pokud je nutné ji celou přefakturovat nájemníkovi, nebo libovolný náklad navíc k nákladům uvedeným výše. <br>Pokud zadáte celkovou částku k přefakturaci, nevyplňujte cenu za kWh ani měsíční cenu.</span>
                    </div>
                </label>

                <input type="number" class="field field-ceny-electro" id="electroPriceAdd" name="electroPriceAdd" step="any" placeholder="Zadejte částku" value="<?= htmlspecialchars((string) ($data['electroPriceAdd'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
            </div>

            <label for="electroPriceAddDesc" class="label_text">Jiné náklady – popis (volitelné) </label>
            <input type="text" name="electroPriceAddDesc" id="electroPriceAddDesc" class="field-1" maxlength="75" placeholder="Např. „Faktura za elektřinu č. 1234 – celková částka“" value="<?= htmlspecialchars((string) ($data['electroPriceAddDesc'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <!--End Ceny-->

        <!--Zálohy-->
        <div class="form-electricity-adv-payments-group">
            <h2 class="calculation-title">VIII. Uhrazené zálohy</h2>

            <div class="zalohy_electro">
                <div class="zalohy_electro_label">
                    <label for="advancedPayments" class="label_text">Součet záloh za elektřinu zaplacených nájemníkem za účtovací období</label>
                </div>
                <input type="number" class="field field-ceny-electro" id="advancedPayments" name="advancedPayments" step="any" placeholder="Zadejte součet záloh" value="<?= htmlspecialchars((string) ($data['advancedPayments'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
            </div>

            <label for="advancedPaymentsDesc" class="label_text">Uhrazené zálohy – poznámka </label>
            <input type="text" name="advancedPaymentsDesc" id="advancedPaymentsDesc" class="field-1" maxlength="75" placeholder="Např. leden 2020 – červen 2020 – 2 000 Kč" value="<?= htmlspecialchars((string) ($data['advancedPaymentsDesc'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <!--End Zálohy-->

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

<template id="elsupplier-modal">
    <?php include APP . '/views/modal_templates/elsupplier.php'; ?>
</template>
