
<svg style="display:none;">
    <!--Help icon-->
    <symbol id="help" viewBox="0 0 24 24">
        <g>
            <path d="M0 0h24v24H0z" fill="none" />
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z" />
        </g>
    </symbol>
</svg>

<div class="user-header">
    <h3>Karta nemovitosti</h3>
</div>

<div class="table-container entity-table">

    <table class="tenants property-profile-table" border="0">

        <tr class="name">
            <td class="col-1">Adresa:</td>
            <td class="col-2" id="property-profile-name"><?= htmlspecialchars($property->address);?></td>
        </tr>
        <tr class="">
            <td class="col-1">Druh nemovitosti:</td>
            <td class="col-2"><?= htmlspecialchars($property->type ?? '');?></td>
        </tr>
        <?php if($property->add_info): ?>
            <tr class="">
                <td class="col-1">Další informace:</td>
                <td class="col-2"><?= htmlspecialchars($property->add_info);?></td>
            </tr>
        <?php endif;?>
        <?php if($property->rent_payment): ?>
            <tr class="">
                <td class="col-1">Nájemné:</td>
                <td class="col-2"><?= $property->rent_payment;?> Kč</td>
            </tr>
        <?php endif;?>
        <?php if($property->services_payment): ?>
            <tr class="">
                <td class="col-1">Záloha na služby:</td>
                <td class="col-2"><?= $property->services_payment;?> Kč</td>
            </tr>
        <?php endif;?>
        <?php if($property->electro_payment): ?>
            <tr class="">
                <td class="col-1">Záloha za elektřinu:</td>
                <td class="col-2"><?= $property->electro_payment;?> Kč</td>
            </tr>
        <?php endif;?>
        <?php foreach (['tenant' => 'Nájemník', 'landlord' => 'Pronajímatel', 'admin' => 'Správce', 'elsupplier' => 'Dodavatel elektřiny'] as $entity => $label): ?>
            <?php if(!empty($persons[$entity])): ?>
                <tr class="">
                    <td class="col-1"><?= $label;?>:</td>
                    <td class="col-2"><a href="<?= $entity;?>s/<?= $persons[$entity]['id'];?>"><?= htmlspecialchars($persons[$entity]['name']);?></a></td>
                </tr>
            <?php endif;?>
        <?php endforeach;?>
        <?php if($property->contract_till): ?>
            <tr class="">
                <td class="col-1">Nájemní smlouva do:</td>
                <td class="col-2"><?= date("d.m.Y", strtotime($property->contract_till));?>
                    <svg class="icon_help help-right-text" data-hint="#real-hint-1">
                        <use xlink: href="#help"></use>
                    </svg>
                    <?php require APP . '/views/Short_hints/property_hints.php'; ?>
                </td>
            </tr>
        <?php endif;?>

    </table>

    <div class="submit_button_div">
        <a class="form-btn btn-submit" href="properties">Zpět</a>
        <a class="form-btn btn-submit" href="properties/<?=$property->id;?>/edit">Upravit</a>
        <a class="form-btn btn-reset" data-item="property" data-id="<?=$property->id;?>" data-href="properties/destroy" id="profile-delete">Smazat</a>
    </div>

</div>

<?php require_once APP . '/views/includes/modal_del_confirmation.php'; ?>
