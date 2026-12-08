<script>
    (function ($) {
        'use strict';

        function initializeUserAccessControls() {
            $('.user-management-form').each(function () {
                const $form = $(this);
                const $adminToggle = $form.find('#is_admin');
                const $permissionBox = $form.find('#Permission');
                const $permissionInputs = $permissionBox.find('.permission-checkbox');
                const $deliveryDriverSection = $form.find('.delivery-driver-section');
                const $presetGroup = $form.find('[data-role-presets]');
                const $presets = $presetGroup.find('[data-permissions]');
                const $custom = $presetGroup.find('[data-custom-permissions]');

                $presets.on('change.userAccess', function () {
                    const selected = $presets.filter(':checked');
                    const permissionIds = new Set();
                    selected.each(function () {
                        this.dataset.permissions.split(',').forEach(id => permissionIds.add(id));
                    });

                    $custom.prop('checked', selected.length === 0);
                    $permissionInputs.each(function () {
                        this.checked = permissionIds.has(this.value);
                    });
                    syncDeliveryDriverSection();
                });

                function selectCustomPermissions() {
                    $presets.prop('checked', false);
                    $custom.prop('checked', true);
                }

                $custom.on('change.userAccess', selectCustomPermissions);
                $permissionInputs.on('change.userAccess', selectCustomPermissions);

                function syncDeliveryDriverSection() {
                    const isAdmin = $adminToggle.is(':checked');
                    const hasDeliveryPermission = $permissionBox
                        .find('.permission-checkbox[value="131"]')
                        .is(':checked');

                    $deliveryDriverSection.toggle(!isAdmin && hasDeliveryPermission);
                }

                function syncPermissionState() {
                    const isAdmin = $adminToggle.is(':checked');

                    $presetGroup.prop('disabled', isAdmin);
                    $permissionInputs.prop('disabled', isAdmin);
                    $permissionBox
                        .toggleClass('is-disabled', isAdmin)
                        .attr('aria-disabled', isAdmin ? 'true' : 'false');
                    $permissionBox.find('.permission-item').toggleClass('is-disabled', isAdmin);
                    syncDeliveryDriverSection();
                }

                $adminToggle.on('change.userAccess', syncPermissionState);
                $permissionInputs.on('change.userAccess', syncDeliveryDriverSection);
                $form.on('reset.userAccess', function () {
                    window.setTimeout(syncPermissionState, 0);
                });

                syncPermissionState();
            });
        }

        $(initializeUserAccessControls);
    })(jQuery);
</script>
