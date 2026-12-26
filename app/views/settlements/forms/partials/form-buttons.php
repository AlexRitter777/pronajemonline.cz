        <!--Buttons-->
        <div class="submit_button_div">
            <input type="submit" class="form-btn btn-submit btn-calc-submit" id="btn_submit" value="<?= $isEdit ? 'Uložit změny' : 'Spočítat' ?>" />
            <?php if($isEdit): ?>
                <a class="form-btn btn-reset" href="/settlements/<?= $settlementId ?>?type=<?= $formType ?>">Zpět</a>
            <?php elseif($isCopy): ?>
                <input type="button" class="form-btn btn-restore" id="btn_restore" value="Obnovit" title="Vrátit hodnoty kopírovaného vyúčtování" />
                <a class="form-btn btn-reset" href="/settlements/create?type=<?= $formType ?>" title="Začít s prázdným formulářem">Vymazat</a>
            <?php else: ?>
                <input type="button" class="form-btn btn-reset" id="btn_clear" value="Vymazat" />
            <?php endif; ?>
        </div>
        <!--End Buttons-->
