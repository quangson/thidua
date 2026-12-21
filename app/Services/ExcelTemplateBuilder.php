<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Sinh các file Excel mẫu (.xlsx) để admin tải về, điền dữ liệu rồi upload lại.
 * Mỗi file đều có dòng ví dụ và 1 sheet "Hướng dẫn" giải thích từng cột.
 */
class ExcelTemplateBuilder
{
    /** Số cột của mỗi khối năm trong file theo dõi thi đua chuẩn mới */
    public const COLS_PER_YEAR = 12;

    public const YEAR_HEADERS = [
        'ĐGXL',
        'Số QĐ XL',
        'Số lượng SK',
        'Số QĐ SK',
        'LĐTT',
        'GK',
        'CSTĐ',
        'Số QĐ Thi đua cơ sở',
        'BK UBND',
        'Số QĐ BK UBND',
        'BK TTCP',
        'Số QĐ BK TTCP',
    ];

    /**
     * Mẫu "FILE THEO DÕI THI ĐUA" — mẫu 1 năm tinh gọn, chỉ gồm STT, Họ và tên, CCCD và khối thi đua của năm.
     */
    public function emulationTemplate(?array $years = null): string
    {
        $years ??= [now()->year];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Theo dõi thi đua');

        // Bỏ ngày sinh và khoa phòng theo yêu cầu, chỉ giữ STT, HỌ VÀ TÊN, CCCD
        $fixed = ['STT', 'HỌ VÀ TÊN', 'CCCD'];

        foreach ($fixed as $i => $label) {
            $letter = $this->col($i + 1);
            $sheet->setCellValue($letter.'1', $label);
            $sheet->mergeCells($letter.'1:'.$letter.'2');
        }

        $col = count($fixed) + 1;
        $firstYearCol = $col;

        foreach ($years as $year) {
            $startColLetter = $this->col($col);
            $endColLetter = $this->col($col + self::COLS_PER_YEAR - 1);

            $sheet->setCellValue($startColLetter.'1', 'NĂM '.$year);
            $sheet->mergeCells($startColLetter.'1:'.$endColLetter.'1');

            foreach (self::YEAR_HEADERS as $offset => $label) {
                $sheet->setCellValue($this->col($col + $offset).'2', $label);
            }

            $col += self::COLS_PER_YEAR;
        }

        $lastCol = $this->col($col - 1);

        // Dòng ví dụ 1: Nguyễn Văn A (HT Xuất sắc, có 1 sáng kiến và QĐ sáng kiến, đạt CSTĐ cơ sở, có QĐ thi đua cơ sở chung)
        $sheet->setCellValue('A3', 1);
        $sheet->setCellValue('B3', 'Nguyễn Văn A');
        $sheet->setCellValueExplicit('C3', '048090001234', DataType::TYPE_STRING);

        $sheet->setCellValue($this->col($firstYearCol).'3', 'Hoàn thành xuất sắc');
        $sheet->setCellValueExplicit($this->col($firstYearCol + 1).'3', '150/QĐ-BV', DataType::TYPE_STRING);
        $sheet->setCellValue($this->col($firstYearCol + 2).'3', 1);
        $sheet->setCellValueExplicit($this->col($firstYearCol + 3).'3', '45/QĐ-SK', DataType::TYPE_STRING);
        $sheet->setCellValue($this->col($firstYearCol + 4).'3', 'x');
        $sheet->setCellValue($this->col($firstYearCol + 5).'3', 'x');
        $sheet->setCellValue($this->col($firstYearCol + 6).'3', 'x');
        $sheet->setCellValueExplicit($this->col($firstYearCol + 7).'3', '180/QĐ-TĐKT', DataType::TYPE_STRING);

        // Dòng ví dụ 2: Trần Thị B (HT Tốt, LĐTT, cùng chung QĐ thi đua cơ sở)
        $sheet->setCellValue('A4', 2);
        $sheet->setCellValue('B4', 'Trần Thị B');
        $sheet->setCellValueExplicit('C4', '048088005678', DataType::TYPE_STRING);

        $sheet->setCellValue($this->col($firstYearCol).'4', 'Hoàn thành tốt');
        $sheet->setCellValueExplicit($this->col($firstYearCol + 1).'4', '150/QĐ-BV', DataType::TYPE_STRING);
        $sheet->setCellValue($this->col($firstYearCol + 2).'4', 0);
        $sheet->setCellValue($this->col($firstYearCol + 4).'4', 'x');
        $sheet->setCellValueExplicit($this->col($firstYearCol + 7).'4', '180/QĐ-TĐKT', DataType::TYPE_STRING);

        $headerRange = 'A1:'.$lastCol.'2';
        $fullRange = 'A1:'.$lastCol.'4';

        $sheet->getStyle($fullRange)->getFont()->setName('Arial');
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER)
            ->setWrapText(true);
        $sheet->getStyle($headerRange)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('DDEBF7');
        $sheet->getStyle($fullRange)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(26);
        $sheet->getColumnDimension('C')->setWidth(18);

        for ($c = $firstYearCol; $c <= $col - 1; $c++) {
            $sheet->getColumnDimension($this->col($c))->setWidth(15);
        }

        $sheet->freezePane('D3');

        $this->addGuideSheet($spreadsheet, [
            ['Cột', 'Bắt buộc?', 'Ý nghĩa / Giá trị hợp lệ'],
            ['STT', 'Không', 'Số thứ tự, để trống cũng được.'],
            ['HỌ VÀ TÊN', 'Có', 'Họ và tên đầy đủ của nhân viên.'],
            ['CCCD', 'Có', 'Đúng 12 chữ số. Dùng làm định danh duy nhất ghép dữ liệu và là Tên đăng nhập của nhân viên.'],
            ['ĐGXL', 'Có', 'Đánh giá xếp loại: Xuất sắc / Tốt / Hoàn thành / Không hoàn thành (viết tắt XS, T, HT, KHT).'],
            ['Số QĐ XL', 'Không', 'Số quyết định đánh giá xếp loại cuối năm (ví dụ: 150/QĐ-BV).'],
            ['Số lượng SK', 'Không', 'Số lượng sáng kiến / đề tài NCKH được công nhận trong năm (0, 1, 2...). Để trống tính là 0.'],
            ['Số QĐ SK', 'Không', 'Số quyết định công nhận sáng kiến của Hội đồng sáng kiến (ví dụ: 45/QĐ-SK).'],
            ['LĐTT', 'Không', 'Lao động tiên tiến — hệ thống TỰ ĐỘNG TÍNH nếu ĐGXL là Tốt hoặc Xuất sắc, hoặc tick "x".'],
            ['GK', 'Không', 'Giấy khen đơn vị — hệ thống tự động tính khi ĐGXL là Xuất sắc, hoặc tick "x".'],
            ['CSTĐ', 'Không', 'Chiến sĩ thi đua cơ sở — hệ thống TỰ ĐỘNG TÍNH khi có từ 1 sáng kiến hoặc ĐGXL Xuất sắc, hoặc tick "x".'],
            ['Số QĐ Thi đua cơ sở', 'Không', 'Số quyết định khen thưởng thi đua cấp cơ sở của đơn vị DÙNG CHUNG cho cả LĐTT, Giấy khen và CSTĐ (ví dụ: 180/QĐ-TĐKT).'],
            ['BK UBND', 'Không', 'Bằng khen UBND tỉnh / thành phố / Bộ / Ngành đã nhận thực tế trong năm (tick "x" nếu có).'],
            ['Số QĐ BK UBND', 'Không', 'Số quyết định tặng Bằng khen UBND tỉnh / Bộ / Ngành (ví dụ: 350/QĐ-UBND).'],
            ['BK TTCP', 'Không', 'Bằng khen Thủ tướng Chính phủ đã nhận thực tế trong năm (tick "x" nếu có).'],
            ['Số QĐ BK TTCP', 'Không', 'Số quyết định tặng Bằng khen của Thủ tướng Chính phủ (ví dụ: 50/QĐ-TTg).'],
            ['', '', ''],
            ['QUY TẮC QUAN TRỌNG', '', 'Nội dung chi tiết'],
            ['Cùng 1 quyết định', '', 'Theo quy chế thi đua, Lao động tiên tiến, Giấy khen và Chiến sĩ thi đua cơ sở được ban hành trong CÙNG 1 QUYẾT ĐỊNH THI ĐUA CƠ SỞ của đơn vị.'],
            ['Sáng kiến', '', 'Sáng kiến có số lượng và quyết định công nhận riêng từ Hội đồng sáng kiến.'],
            ['Tạo tài khoản tự động', '', 'Nhân viên mới chưa có trong hệ thống sẽ được tự động tạo hồ sơ và tài khoản đăng nhập với mật khẩu mặc định Admin@123.'],
            ['Cập nhật không trùng', '', 'Nếu import lại một nhân viên và năm đã có trong hệ thống, dữ liệu sẽ được cập nhật đè mới nhất, không sinh trùng lặp bản ghi.'],
        ]);

        return $this->save($spreadsheet);
    }

    /**
     * Mẫu tạo tài khoản nhân viên — mỗi thành phần 1 cột riêng.
     */
    public function employeeAccountTemplate(): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Tài khoản nhân viên');

        $headers = [
            'ma_nhan_vien', 'ho_ten', 'ngay_sinh', 'cccd', 'khoa_phong', 'doi_tuong',
            'vi_tri_viec_lam', 'chuc_danh', 'so_dien_thoai', 'ngay_vao_lam', 'ghi_chu',
            'password', 'role',
        ];

        foreach ($headers as $i => $header) {
            $sheet->setCellValue($this->col($i + 1).'1', $header);
        }

        $examples = [
            ['NV001', 'Nguyễn Văn A', '19/08/1994', '048094001234', 'Khoa Cấp tính Nam', 'Viên chức', 'BS Trưởng khoa', 'Bác sĩ', '0905123456', '15/01/2024', '', '', 'employee'],
            ['NV002', 'Trần Thị B', '05/02/1988', '048088006171', 'Khoa Dược', 'HĐLĐ 68', 'Điều dưỡng', 'Điều dưỡng', '0906234567', '01/06/2023', '', '', 'employee'],
        ];

        foreach ($examples as $r => $rowValues) {
            foreach ($rowValues as $c => $value) {
                $sheet->setCellValueExplicit(
                    $this->col($c + 1).($r + 2),
                    (string) $value,
                    DataType::TYPE_STRING
                );
            }
        }

        $lastCol = $this->col(count($headers));

        $sheet->getStyle('A1:'.$lastCol.'3')->getFont()->setName('Arial');
        $sheet->getStyle('A1:'.$lastCol.'1')->getFont()->setBold(true);
        $sheet->getStyle('A1:'.$lastCol.'1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('DDEBF7');
        $sheet->getStyle('A1:'.$lastCol.'3')->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        for ($c = 1; $c <= count($headers); $c++) {
            $sheet->getColumnDimension($this->col($c))->setWidth(18);
        }

        $sheet->freezePane('A2');

        $this->addGuideSheet($spreadsheet, [
            ['Cột', 'Bắt buộc?', 'Ý nghĩa / giá trị hợp lệ'],
            ['ma_nhan_vien', 'Có', 'Mã nhân viên, không được trùng.'],
            ['ho_ten', 'Có', 'Họ tên đầy đủ.'],
            ['ngay_sinh', 'Không', 'Ngày sinh, định dạng ngày/tháng/năm.'],
            ['cccd', 'Có', 'Đúng 12 số. Đây là TÊN ĐĂNG NHẬP của nhân viên.'],
            ['khoa_phong', 'Không', 'Khoa/phòng công tác. Tên chưa có trong Danh mục Khoa/phòng sẽ được tự thêm vào danh mục khi import.'],
            ['doi_tuong', 'Không', 'Ví dụ: Viên chức, HĐLĐ 68, HĐ khoán, HĐLĐ.'],
            ['vi_tri_viec_lam', 'Không', 'Ví dụ: BS Trưởng khoa, Điều dưỡng trưởng, Bác sĩ...'],
            ['chuc_danh', 'Không', 'Ví dụ: Bác sĩ, Điều dưỡng, Dược, Kế toán, Hộ lý...'],
            ['so_dien_thoai', 'Không', 'Số điện thoại liên hệ.'],
            ['ngay_vao_lam', 'Không', 'Ngày bắt đầu làm việc.'],
            ['ghi_chu', 'Không', 'Ghi chú thêm nếu có.'],
            ['password', 'Không', 'Để trống sẽ dùng mật khẩu mặc định Admin@123 và bắt buộc đổi ở lần đăng nhập đầu tiên.'],
            ['role', 'Không', 'employee (mặc định) hoặc admin. Để trống tính là employee.'],
            ['', '', ''],
            ['LƯU Ý', '', 'Nội dung'],
            ['Dòng 1', '', 'Tiêu đề cột — giữ nguyên, không đổi tên, không xoá.'],
            ['Dòng 2 trở đi', '', 'Dữ liệu từng người. Xoá 2 dòng ví dụ trước khi nhập dữ liệu thật.'],
            ['Trùng dữ liệu', '', 'CCCD đã có trong hệ thống sẽ được CẬP NHẬT thông tin, không tạo trùng. Mã nhân viên trùng với người khác thì bỏ qua dòng đó.'],
            ['Bỏ trống mã NV', '', 'Nếu không điền ma_nhan_vien, hệ thống dùng luôn số CCCD làm mã nhân viên.'],
            ['Tiêu đề tiếng Việt', '', 'Import cũng nhận file có tiêu đề tiếng Việt: Họ và tên, Khoa/Phòng, Đối tượng, Vị trí việc làm, Chức danh, Số điện thoại, CCCD, Ghi chú.'],
        ]);

        return $this->save($spreadsheet);
    }

    private function addGuideSheet(Spreadsheet $spreadsheet, array $rows): void
    {
        $guide = $spreadsheet->createSheet();
        $guide->setTitle('Hướng dẫn');

        $colCount = 0;

        foreach ($rows as $r => $cols) {
            $colCount = max($colCount, count($cols));

            foreach ($cols as $c => $value) {
                $guide->setCellValue($this->col($c + 1).($r + 1), $value);
            }
        }

        $range = 'A1:'.$this->col($colCount).count($rows);

        $guide->getStyle($range)->getFont()->setName('Arial');
        $guide->getStyle('A1:'.$this->col($colCount).'1')->getFont()->setBold(true);
        $guide->getStyle($range)->getAlignment()->setWrapText(true);

        $guide->getColumnDimension('A')->setWidth(26);
        $guide->getColumnDimension('B')->setWidth($colCount > 2 ? 14 : 90);

        if ($colCount > 2) {
            $guide->getColumnDimension('C')->setWidth(90);
        }
    }

    private function col(int $index): string
    {
        return Coordinate::stringFromColumnIndex($index);
    }

    private function save(Spreadsheet $spreadsheet): string
    {
        $spreadsheet->setActiveSheetIndex(0);

        $path = tempnam(sys_get_temp_dir(), 'tpl_').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        return $path;
    }
}
