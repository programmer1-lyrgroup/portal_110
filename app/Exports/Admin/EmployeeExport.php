<?php

namespace App\Exports\Admin;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class EmployeeExport implements FromView, WithDrawings
{
	private $Mod_App = 'portal';
	private $rs;

	public function __construct($rs)
	{
		$this->rs = $rs;
	}

	public function drawings()
	{
		$drawing = new Drawing();
		$drawing->setCoordinates('A1');
		$drawing->setPath(public_path('/media/logos/lgc-logo-full.png'));
		$drawing->setHeight(39);
		return $drawing;
	}

	public function registerEvents(): array
	{
		return [
			AfterSheet::class  => function (AfterSheet $event) {
				$event->sheet->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
			},
		];
	}

	public function view(): View
	{
		return view('exports.excel.admin.employee', ["rs" => $this->rs]);
	} // (End Of) => public function view(): View

} // (End Of) => class EmployeeExport implements FromView