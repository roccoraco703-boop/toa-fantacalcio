<?php

namespace Modules\Core\Libraries;

use CodeIgniter\Model;

class CrudGenerator
{
    /**
     * Genera una tabella HTML da un modello CodeIgniter.
     */
    public static function table(Model $model, array $columns = []): string
    {
        $rows = $model->findAll();

        if (empty($columns)) {
            $columns = array_keys($rows[0] ?? []);
        }

        $html = '<div class="card"><table style="width:100%;border-collapse:collapse;">';
        $html .= '<thead><tr>';
        foreach ($columns as $col) {
            $html .= '<th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;text-transform:uppercase;">' . ucfirst($col) . '</th>';
        }
        $html .= '<th style="width:80px;"></th>';
        $html .= '</tr></thead><tbody>';

        foreach ($rows as $row) {
            $html .= '<tr style="border-bottom:1px solid var(--dark-lighter);">';
            foreach ($columns as $col) {
                $value = is_array($row) ? ($row[$col] ?? '') : ($row->$col ?? '');
                $html .= '<td style="padding:0.75rem;color:var(--text);font-size:0.9rem;">' . esc((string) $value) . '</td>';
            }
            $html .= '<td style="padding:0.75rem;"><a href="#" style="color:var(--primary);text-decoration:none;">Edit</a></td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }
}
