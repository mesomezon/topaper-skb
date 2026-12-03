<?php

namespace App\Livewire\Concerns;

/**
 * 登録・更新に失敗したとき、フォーム先頭の文言へスクロールしてフォーカスする。
 */
trait AnnouncesSaveFailure
{
    public bool $saveFailed = false;

    protected function failSave(string $panelId, string $alertId): void
    {
        $this->saveFailed = true;

        $panelId = json_encode($panelId);
        $alertId = json_encode($alertId);

        $this->js(<<<JS
            (() => {
                const panel = document.getElementById({$panelId});
                const alert = document.getElementById({$alertId});
                if (panel) {
                    panel.scrollIntoView({ block: 'start' });
                }
                if (alert) {
                    alert.focus({ preventScroll: true });
                }
            })()
        JS);
    }
}
