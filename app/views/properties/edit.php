
<div class="user-header">
    <h3>Karta nemovitosti</h3>
</div>

<div class="table-container entity-table">

    <form method="post" name="property" action="properties/<?= $property->id;?>/update" data-type="classic">
        <table class="tenants" border="0">

            <tr class="">
                <td class="col-1">
                    <label for="property_address">Adresa*</label>
                </td>
                <td class="col-2">
                    <input
                        class="input-profile <?= !empty($errors['property_address']) ? 'error_field_form' : '';?>"
                        type="text"
                        name="property_address"
                        id="property_address"
                        value="<?= htmlspecialchars((string)($old['property_address'] ?? $property->address));?>"
                    >
                </td>
            </tr>
            <tr class="">
                <td class="col-1">
                    <label for="property_type">Druh nemovitosti*</label>
                </td>
                <td class="col-2">
                    <input
                        class="input-profile <?= !empty($errors['property_type']) ? 'error_field_form' : '';?>"
                        type="text"
                        name="property_type"
                        id="property_type"
                        value="<?= htmlspecialchars((string)($old['property_type'] ?? $property->type));?>"
                    >
                </td>
            </tr>

            <tr class="">
                <td class="col-1">
                    <label for="property_add_info">Další informace</label>
                </td>
                <td class="col-2">
                    <input
                        class="input-profile <?= !empty($errors['property_add_info']) ? 'error_field_form' : '';?>"
                        type="text"
                        name="property_add_info"
                        id="property_add_info"
                        value="<?= htmlspecialchars((string)($old['property_add_info'] ?? $property->add_info));?>"
                    >
                </td>
            </tr>
            <tr class="">
                <td class="col-1">
                    <label for="input_landlord_list">Pronajímatel</label>
                </td>
                <td class="col-2 landlord">
                    <select
                        class="input-profile select-landlord-list <?= !empty($errors['property_landlord']) ? 'error_field_form' : '';?>"
                        id="input_landlord_list"
                        name="property_landlord"
                    >
                        <?php if(!empty($persons['landlord'])): ?>
                            <option value="<?= $persons['landlord']['id'];?>" selected><?= htmlspecialchars($persons['landlord']['name']);?></option>
                        <?php endif;?>
                    </select>
                </td>
            </tr>
            <tr class="">
                <td class="col-1">
                    <label for="input_tenant_list">Nájemník</label>
                </td>
                <td class="col-2 tenant">
                    <select
                        class="input-profile select-tenant-list <?= !empty($errors['property_tenant']) ? 'error_field_form' : '';?>"
                        id="input_tenant_list"
                        name="property_tenant"
                    >
                        <?php if(!empty($persons['tenant'])): ?>
                            <option value="<?= $persons['tenant']['id'];?>" selected><?= htmlspecialchars($persons['tenant']['name']);?></option>
                        <?php endif;?>
                    </select>
                </td>
            </tr>
            <tr class="">
                <td class="col-1">
                    <label for="input_admin_list">Správce</label>
                </td>
                <td class="col-2 admin">
                    <select
                        class="input-profile select-admin-list <?= !empty($errors['property_admin']) ? 'error_field_form' : '';?>"
                        id="input_admin_list"
                        name="property_admin"
                    >
                        <?php if(!empty($persons['admin'])): ?>
                            <option value="<?= $persons['admin']['id'];?>" selected><?= htmlspecialchars($persons['admin']['name']);?></option>
                        <?php endif;?>
                    </select>
                </td>
            </tr>
            <tr class="">
                <td class="col-1">
                    <label for="input_elsupplier_list">Dodavatel elektřiny</label>
                </td>
                <td class="col-2 elsupplier">
                    <select
                        class="input-profile select-elsupplier-list <?= !empty($errors['property_elsupplier']) ? 'error_field_form' : '';?>"
                        id="input_elsupplier_list"
                        name="property_elsupplier"
                    >
                        <?php if(!empty($persons['elsupplier'])): ?>
                            <option value="<?= $persons['elsupplier']['id'];?>" selected><?= htmlspecialchars($persons['elsupplier']['name']);?></option>
                        <?php endif;?>
                    </select>
                </td>
            </tr>
            <tr class="">
                <td class="col-1">
                    <label for="property_rent_payment">Nájemné</label>
                </td>
                <td class="col-2">
                    <input
                        class="input-profile <?= !empty($errors['property_rent_payment']) ? 'error_field_form' : '';?>"
                        type="text"
                        name="property_rent_payment"
                        id="property_rent_payment"
                        value="<?= htmlspecialchars((string)($old['property_rent_payment'] ?? $property->rent_payment));?>"
                    >
                </td>
            </tr>
            <tr class="">
                <td class="col-1">
                    <label for="property_services_payment">Záloha na služby</label>
                </td>
                <td class="col-2">
                    <input
                        class="input-profile <?= !empty($errors['property_services_payment']) ? 'error_field_form' : '';?>"
                        type="text"
                        name="property_services_payment"
                        id="property_services_payment"
                        value="<?= htmlspecialchars((string)($old['property_services_payment'] ?? $property->services_payment));?>"
                    >
                </td>
            </tr>
            <tr class="">
                <td class="col-1">
                    <label for="property_electro_payment">Záloha za elektřinu</label>
                </td>
                <td class="col-2">
                    <input
                        class="input-profile <?= !empty($errors['property_electro_payment']) ? 'error_field_form' : '';?>"
                        type="text"
                        name="property_electro_payment"
                        id="property_electro_payment"
                        value="<?= htmlspecialchars((string)($old['property_electro_payment'] ?? $property->electro_payment));?>"
                    >
                </td>
            </tr>
            <tr class="">
                <td class="col-1">
                    <label for="property_contract_till">Nájemní smlouva do</label>
                </td>
                <td class="col-2">
                    <input
                        class="input-profile <?= !empty($errors['property_contract_till']) ? 'error_field_form' : '';?>"
                        type="date"
                        name="property_contract_till"
                        id="property_contract_till"
                        value="<?= htmlspecialchars((string)($old['property_contract_till'] ?? $property->contract_till));?>"
                    >
                </td>
            </tr>


        </table>
        <?= $tokenInput; ?>

        <div class="errors_field errors_field_table">
            <?=componet('errors', [
                'errors' => $errors,
            ]);?>
        </div>

        <div class="submit_button_div">
            <input type="submit" class="form-btn btn-submit" id="profile_submit" value="Uložit">
            <a class="form-btn btn-reset" href="properties/<?= $property->id;?>">Zpět</a>
        </div>
    </form>



</div>

<?php foreach (['landlord', 'tenant', 'admin', 'elsupplier'] as $entity): ?>
    <template id="<?= $entity;?>-modal">
        <?php include APP . "/views/modal-templates/{$entity}.php"; ?>
    </template>
<?php endforeach;?>
