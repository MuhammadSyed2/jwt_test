<?php

namespace App\Jobs;

use App\Models\MainData;
use App\Models\Table1Info;
use App\Models\Table2Info;
use App\Models\Table3Info;
use App\Models\Table4Info;
use App\Models\Table5Info;
use App\Models\Table6Info;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use League\Csv\Reader;

class ProcessCsvImport implements ShouldQueue
{
    use Queueable, Dispatchable, InteractsWithQueue, SerializesModels;

    protected const COLUMN_MAPPING = [
        // Original CSV Header => [Target Table, Target Column]
        // 'csv_pk'     => ['main_data', 'original_csv_pk'],
        
        // Columns for Table 1
        'Day'                           => ['table1_infos', 'column_a'],
        'Date'                          => ['table1_infos', 'column_b'],
        'Size'                          => ['table1_infos', 'column_c'],
        'Category'                      => ['table1_infos', 'column_d'],
        'Blockchain'                    => ['table1_infos', 'column_e'],
        'Use-Case'                      => ['table1_infos', 'column_f'],
        'Token-Type'                    => ['table1_infos', 'column_g'],
        'Stake-possible'                => ['table1_infos', 'column_h'],
        'Staking-Type'                  => ['table1_infos', 'column_i'],
        'Setting'                       => ['table1_infos', 'column_j'],
        'Name'                          => ['table1_infos', 'column_k'],
        'Symbol'                        => ['table1_infos', 'column_l'],
        'SymbolFMP'                     => ['table1_infos', 'column_m'],
        'LaunchYear'                    => ['table1_infos', 'column_n'],
        'ico_date'                      => ['table1_infos', 'column_o'],
        'price'                         => ['table1_infos', 'column_p'],
        'Currency_Exchange'             => ['table1_infos', 'column_q'],
        'Market_Cap_(in_Billions)'      => ['table1_infos', 'column_r'],
        'changePercentage'              => ['table1_infos', 'column_s'],
        'change'                        => ['table1_infos', 'column_t'],
        'dominance_pct'                 => ['table1_infos', 'column_u'],
        'volume_24h'                    => ['table1_infos', 'column_v'],
        'dayLow'                        => ['table1_infos', 'column_w'],
        'dayHigh'                       => ['table1_infos', 'column_x'],
        'yearLow'                       => ['table1_infos', 'column_y'],
        'yearHigh'                      => ['table1_infos', 'column_z'],
        'Overall'                       => ['table1_infos', 'column_aa'],
        'Tokenomics'                    => ['table1_infos', 'column_ab'],
        'circulating_supply'            => ['table1_infos', 'column_ac'],
        'total_supply'                  => ['table1_infos', 'column_ad'],
        'FDV'                           => ['table1_infos', 'column_ae'],
        'FDV_to_Mcap_Ratio'             => ['table1_infos', 'column_af'],
        'FDV_to_Mcap_Ratio_Value'       => ['table1_infos', 'column_ag'],
        'circulating_ratio_pct'         => ['table1_infos', 'column_ah'],
        'circulating_ratio_pct_Value'   => ['table1_infos', 'column_ai'],
        'MaxSupplyAvailable'            => ['table1_infos', 'column_aj'],
        'MaxSupplyAvailable_Value'      => ['table1_infos', 'column_ak'],
        'SupplyInflationScore'          => ['table1_infos', 'column_al'],
        'SupplyInflationScore_Value'    => ['table1_infos', 'column_am'],
        'Tokenomics_Score'              => ['table1_infos', 'column_an'],
        'Tokenomics_Score_Value'        => ['table1_infos', 'column_ao'],
        'Performance'                   => ['table1_infos', 'column_ap'],
        'YTD'                           => ['table1_infos', 'column_aq'],
        'YTD_Value'                     => ['table1_infos', 'column_ar'],
        'return_1w'                     => ['table1_infos', 'column_as'],
        'return_1w_Value'               => ['table1_infos', 'column_at'],
        'return_1m'                     => ['table1_infos', 'column_au'],
        'return_1m_Value'               => ['table1_infos', 'column_av'],
        'return_3m'                     => ['table1_infos', 'column_aw'],
        'return_3m_Value'               => ['table1_infos', 'column_ax'],

        // Columns for Table 2
        'return_6m'                     => ['table2_infos', 'column_ay'],
        'return_6m_Value'               => ['table2_infos', 'column_az'],
        'return_1y'                     => ['table2_infos', 'column_ba'],
        'return_1y_Value'               => ['table2_infos', 'column_bb'],
        'return_3y'                     => ['table2_infos', 'column_bc'],
        'return_3y_Value'               => ['table2_infos', 'column_bd'],
        'return_5y'                     => ['table2_infos', 'column_be'],
        'return_5y_Value'               => ['table2_infos', 'column_bf'],
        'CARG_5y'                       => ['table2_infos', 'column_bg'],
        'CARG_5y_value'                 => ['table2_infos', 'column_bh'],
        'outperf_1w_vs_btc'             => ['table2_infos', 'column_bi'],
        'outperf_1w_vs_btc_Value'       => ['table2_infos', 'column_bj'],
        'outperf_1m_vs_btc'             => ['table2_infos', 'column_bk'],
        'outperf_1m_vs_btc_Value'       => ['table2_infos', 'column_bl'],
        'outperf_3m_vs_btc'             => ['table2_infos', 'column_bm'],
        'outperf_3m_vs_btc_Value'       => ['table2_infos', 'column_bn'],
        'outperf_6m_vs_btc'             => ['table2_infos', 'column_bo'],
        'outperf_6m_vs_btc_Value'       => ['table2_infos', 'column_bp'],
        'outperf_1y_vs_btc'             => ['table2_infos', 'column_bq'],
        'outperf_1y_vs_btc_Value'       => ['table2_infos', 'column_br'],
        'MaxDrop1D'                     => ['table2_infos', 'column_bs'],
        'MaxDrop1D_Value'               => ['table2_infos', 'column_bt'],
        'FearGreedScore'                => ['table2_infos', 'column_bu'],
        'FearGreedScore_Value'          => ['table2_infos', 'column_bv'],
        'Volatility_Risk'               => ['table2_infos', 'column_bw'],
        'BetaVsBTC'                     => ['table2_infos', 'column_bx'],
        'BetaVsBTC_Value'               => ['table2_infos', 'column_by'],
        'Volatilität_30D'               => ['table2_infos', 'column_bz'],
        'Volatilität_30D_Value'         => ['table2_infos', 'column_ca'],
        'volatility_ratio'              => ['table2_infos', 'column_cb'],
        'volatility_ratio_Value'        => ['table2_infos', 'column_cc'],
        'volatility_score'              => ['table2_infos', 'column_cd'],
        'volatility_score_Value'        => ['table2_infos', 'column_ce'],
        'VolatilitySpikeAlert'          => ['table2_infos', 'column_cf'],
        'VolatilitySpikeAlert_Value'    => ['table2_infos', 'column_cg'],
        'Drawdown'                      => ['table2_infos', 'column_ch'],
        'Drawdown_Value'                => ['table2_infos', 'column_ci'],
        'MaxDrawdown_90D'               => ['table2_infos', 'column_cj'],
        'MaxDrawdown_90D_Value'         => ['table2_infos', 'column_ck'],
        'RisikoScore'                   => ['table2_infos', 'column_cl'],
        'RisikoScore_Value'             => ['table2_infos', 'column_cm'],
        'missing_prices_7d'             => ['table2_infos', 'column_cn'],
        'missing_prices_7d_Value'       => ['table2_infos', 'column_co'],
        'SortinoRatio'                  => ['table2_infos', 'column_cp'],
        'SortinoRatio_Value'            => ['table2_infos', 'column_cq'],
        'SharpeRatio90D'                => ['table2_infos', 'column_cr'],
        'SharpeRatio90D_Value'          => ['table2_infos', 'column_cs'],
        'MeanReversion'                 => ['table2_infos', 'column_ct'],
        'MeanReversion_Value'           => ['table2_infos', 'column_cu'],
        'reversal_signal'               => ['table2_infos', 'column_cv'],

        // Columns for Table 3
        'reversal_signal_Value'         => ['table3_infos', 'column_cw'],
        'Liquidität'                    => ['table3_infos', 'column_cx'],
        'volume_to_marketcap'           => ['table3_infos', 'column_cy'],
        'volume_to_marketcap_Value'     => ['table3_infos', 'column_cz'],
        'mcap_to_volume_30d'            => ['table3_infos', 'column_da'],
        'mcap_to_volume_30d_Value'      => ['table3_infos', 'column_db'],
        'liquidity_stress_Long'         => ['table3_infos', 'column_dc'],
        'liquidity_stress_long_Value'   => ['table3_infos', 'column_dd'],
        'liquidity_stress_mid'          => ['table3_infos', 'column_de'],
        'liquidity_stress_mid_Value'    => ['table3_infos', 'column_df'],
        'liquidity_stress_short'        => ['table3_infos', 'column_dg'],
        'liquidity_stress_short_Value'  => ['table3_infos', 'column_dh'],
        'PriceCompressionScore'         => ['table3_infos', 'column_di'],
        'PriceCompressionScore_Value'   => ['table3_infos', 'column_dj'],
        'Strategy'                      => ['table3_infos', 'column_dk'],
        'TrendScore'                    => ['table3_infos', 'column_dl'],
        'Momentum_Strategy'             => ['table3_infos', 'column_dm'],
        'Relative Strength vs BTC'      => ['table3_infos', 'column_dn'],
        'Tokenomics_Strategy'           => ['table3_infos', 'column_do'],
        'Supply Squeeze'                => ['table3_infos', 'column_dp'],
        'Liquidity Strength'            => ['table3_infos', 'column_dq'],
        'Low Volatility Accumulation'   => ['table3_infos', 'column_dr'],
        'Volatility Spike Breakout'     => ['table3_infos', 'column_ds'],
        'Breakout'                      => ['table3_infos', 'column_dt'],
        'Reversal Bounce'               => ['table3_infos', 'column_du'],
        'Price Compression'             => ['table3_infos', 'column_dv'],
        'Drawdown Recovery'             => ['table3_infos', 'column_dw'],
        'Sharpe/Sortino High Conviction'=> ['table3_infos', 'column_dx'],
        'Risk-Adjusted Trend'           => ['table3_infos', 'column_dy'],
        'Multi-Factor'                  => ['table3_infos', 'column_dz'],
        'Technical_analysis'            => ['table3_infos', 'column_ea'],
        'Momentum'                      => ['table3_infos', 'column_eb'],
        'Momentum _20D'                 => ['table3_infos', 'column_ec'],
        'Momentum _20D_Value'           => ['table3_infos', 'column_ed'],
        'ROC'                           => ['table3_infos', 'column_ee'],
        'ROC_Value'                     => ['table3_infos', 'column_ef'],
        'Stochastics'                   => ['table3_infos', 'column_eg'],
        'Stochastics_Value'             => ['table3_infos', 'column_eh'],
        'Williams_%R'                   => ['table3_infos', 'column_ei'],
        'Williams_%R_Value'             => ['table3_infos', 'column_ej'],
        'RSL'                           => ['table3_infos', 'column_ek'],
        'RSL_Value'                     => ['table3_infos', 'column_el'],
        'Momentum_Indicator'            => ['table3_infos', 'column_em'],
        'Momentum_Indicator_Value'      => ['table3_infos', 'column_en'],
        'KST'                           => ['table3_infos', 'column_eo'],
        'KST_Value'                     => ['table3_infos', 'column_ep'],
        'TRIX'                          => ['table3_infos', 'column_eq'],
        'TRIX_Value'                    => ['table3_infos', 'column_er'],
        'Coppock'                       => ['table3_infos', 'column_es'],
        'Coppock_Value'                 => ['table3_infos', 'column_et'],

        // Columns for Table 4
        'RSI'                           => ['table4_infos', 'column_eu'],
        'RSI_Value'                     => ['table4_infos', 'column_ev'],
        'Oscillators'                   => ['table4_infos', 'column_ew'],
        'CCI'                           => ['table4_infos', 'column_ex'],
        'CCI_Value'                     => ['table4_infos', 'column_ey'],
        'MFI'                           => ['table4_infos', 'column_ez'],
        'MFI_Value'                     => ['table4_infos', 'column_fa'],
        'Detrend'                       => ['table4_infos', 'column_fb'],
        'Detrend_Value'                 => ['table4_infos', 'column_fc'],
        'OB_OS'                         => ['table4_infos', 'column_fd'],
        'OB_OS_Value'                   => ['table4_infos', 'column_fe'],
        'Trend'                         => ['table4_infos', 'column_ff'],
        'priceAvg50'                    => ['table4_infos', 'column_fg'],
        'priceAvg50_Value'              => ['table4_infos', 'column_fh'],
        'priceAvg200'                   => ['table4_infos', 'column_fi'],
        'priceAvg200_Value'             => ['table4_infos', 'column_fj'],
        'Trend_Category'                => ['table4_infos', 'column_fk'],
        'Trend_Category_Value'          => ['table4_infos', 'column_fl'],
        'MACD'                          => ['table4_infos', 'column_fm'],
        'MACD_Value'                    => ['table4_infos', 'column_fn'],
        'ADX'                           => ['table4_infos', 'column_fo'],
        'ADX_Value'                     => ['table4_infos', 'column_fp'],
        'SMA_(short)'                   => ['table4_infos', 'column_fq'],
        'SMA_3_Value'                   => ['table4_infos', 'column_fr'],
        'SMA_3_Value2'                  => ['table4_infos', 'column_fs'],
        'SMA_8_Value'                   => ['table4_infos', 'column_ft'],
        'SMA_8_Value2'                  => ['table4_infos', 'column_fu'],
        'SMA_(medium)'                  => ['table4_infos', 'column_fv'],
        'SMA_18_Value'                  => ['table4_infos', 'column_fw'],
        'SMA_18_Value2'                 => ['table4_infos', 'column_fx'],
        'SMA_50_Value'                  => ['table4_infos', 'column_fy'],
        'SMA_50_Value2'                 => ['table4_infos', 'column_fz'],
        'SMA_(long)'                    => ['table4_infos', 'column_ga'],
        'SMA_90_Value'                  => ['table4_infos', 'column_gb'],
        'SMA_90_Value2'                 => ['table4_infos', 'column_gc'],
        'SMA_200_Value'                 => ['table4_infos', 'column_gd'],
        'SMA_200_Value2'                => ['table4_infos', 'column_ge'],
        'SMA_Cross_short'               => ['table4_infos', 'column_gf'],
        'SMA_Cross_medium'              => ['table4_infos', 'column_gg'],
        'SMA_Cross_long'                => ['table4_infos', 'column_gh'],
        'PSAR'                          => ['table4_infos', 'column_gi'],
        'PSAR_Value'                    => ['table4_infos', 'column_gj'],
        'Ichimoku'                      => ['table4_infos', 'column_gk'],
        'Volatility'                    => ['table4_infos', 'column_gl'],
        'ATR'                           => ['table4_infos', 'column_gm'],
        'ATR_Value'                     => ['table4_infos', 'column_gn'],
        'Bollinger'                     => ['table4_infos', 'column_go'],
        'Bollinger_Value'               => ['table4_infos', 'column_gp'],
        'EMV'                           => ['table4_infos', 'column_gq'],
        'Volume'                        => ['table4_infos', 'column_gr'],

        // Columns for Table 5
        'AD'                                => ['table5_infos', 'column_gs'],
        'NVI'                               => ['table5_infos', 'column_gt'],
        'NVI_Value'                         => ['table5_infos', 'column_gu'],
        'OBV'                               => ['table5_infos', 'column_gv'],
        'PVT'                               => ['table5_infos', 'column_gw'],
        'support'                           => ['table5_infos', 'column_gx'],
        'Horizontal_support_Value'          => ['table5_infos', 'column_gy'],
        'Horizontal_support_Value_%'        => ['table5_infos', 'column_gz'],
        'Horizontal_support'                => ['table5_infos', 'column_ha'],
        'Ichimoku_Senkou_support_Value'     => ['table5_infos', 'column_hb'],
        'Ichimoku_Senkou_support_Value_%'   => ['table5_infos', 'column_hc'],
        'Ichimoku_Senkou_support'           => ['table5_infos', 'column_hd'],
        'Pivot_S1_Value'                    => ['table5_infos', 'column_he'],
        'Pivot_S1_Value_%'                  => ['table5_infos', 'column_hf'],
        'Pivot_S1'                          => ['table5_infos', 'column_hg'],
        'Pivot_S2_Value'                    => ['table5_infos', 'column_hh'],
        'Pivot_S2_Value_%'                  => ['table5_infos', 'column_hi'],
        'Pivot_S2'                          => ['table5_infos', 'column_hj'],
        'Pivot_S3_Value'                    => ['table5_infos', 'column_hk'],
        'Pivot_S3_Value_%'                  => ['table5_infos', 'column_hl'],
        'Pivot_S3'                          => ['table5_infos', 'column_hm'],
        'Bollinger_Lower_Value'             => ['table5_infos', 'column_hn'],
        'Bollinger_Lower_Value_%'           => ['table5_infos', 'column_ho'],
        'Bollinger_Lower'                   => ['table5_infos', 'column_hp'],
        'Fibo_23_6_sup_Value'               => ['table5_infos', 'column_hq'],
        'Fibo_23_6_sup_Value_%'             => ['table5_infos', 'column_hr'],
        'Fibo_23_6_support'                 => ['table5_infos', 'column_hs'],
        'Fibo_38_2_sup_Value'               => ['table5_infos', 'column_ht'],
        'Fibo_38_2_sup_Value_%'             => ['table5_infos', 'column_hu'],
        'Fibo_38_2_support'                 => ['table5_infos', 'column_hv'],
        'Fibo_50_sup_Value'                 => ['table5_infos', 'column_hw'],
        'Fibo_50_sup_Value_%'               => ['table5_infos', 'column_hx'],
        'Fibo_50_support'                   => ['table5_infos', 'column_hy'],
        'Fibo_61_8_sup_Value'               => ['table5_infos', 'column_hz'],
        'Fibo_61_8_sup_Value_%'             => ['table5_infos', 'column_ia'],
        'Fibo_61_8_support'                 => ['table5_infos', 'column_ib'],
        'Fibo_78_6_sup_Value'               => ['table5_infos', 'column_ic'],
        'Fibo_78_6_sup_Value_%'             => ['table5_infos', 'column_id'],
        'Fibo_78_6__support'                => ['table5_infos', 'column_ie'],
        'resistance'                        => ['table5_infos', 'column_if'],
        'Horizontal_resistance_Value'       => ['table5_infos', 'column_ig'],
        'Horizontal_resistance_Value_%'     => ['table5_infos', 'column_ih'],
        'Horizontal_resistance'             => ['table5_infos', 'column_ii'],
        'Ichimoku_Senkou_resistance_Value'  => ['table5_infos', 'column_ij'],
        'Ichimoku_Senkou_resistance_Value_%'=> ['table5_infos', 'column_ik'],
        'Ichimoku_Senkou_resistance'        => ['table5_infos', 'column_il'],
        'Bollinger_Upper_Value'             => ['table5_infos', 'column_im'],
        'Bollinger_Upper_Value_%'           => ['table5_infos', 'column_in'],
        'Bollinger_Upper'                   => ['table5_infos', 'column_io'],
        'Pivot_R1_Value'                    => ['table5_infos', 'column_ip'],

        // Columns for Table 6
        'Pivot_R1_Value_%'                  => ['table6_infos', 'column_iq'],
        'Pivot_R1'                          => ['table6_infos', 'column_ir'],
        'Pivot_R2_Value'                    => ['table6_infos', 'column_is'],
        'Pivot_R2_Value_%'                  => ['table6_infos', 'column_it'],
        'Pivot_R2'                          => ['table6_infos', 'column_iu'],
        'Pivot_R3_Value'                    => ['table6_infos', 'column_iv'],
        'Pivot_R3_Value_%'                  => ['table6_infos', 'column_iw'],
        'Pivot_R3'                          => ['table6_infos', 'column_ix'],
        'Fibo_23_6_res_Value'               => ['table6_infos', 'column_iy'],
        'Fibo_23_6_res_Value_%'             => ['table6_infos', 'column_iz'],
        'Fibo_23_6_resistance'              => ['table6_infos', 'column_ja'],
        'Fibo_38_2_res_Value'               => ['table6_infos', 'column_jb'],
        'Fibo_38_2_res_Value_%'             => ['table6_infos', 'column_jc'],
        'Fibo_38_2_resistance'              => ['table6_infos', 'column_jd'],
        'Fibo_50_res_Value'                 => ['table6_infos', 'column_je'],
        'Fibo_50_res_Value_%'               => ['table6_infos', 'column_jf'],
        'Fibo_50_resistance'                => ['table6_infos', 'column_jg'],
        'Fibo_61_8_res_Value'               => ['table6_infos', 'column_jh'],
        'Fibo_61_8_res_Value_%'             => ['table6_infos', 'column_ji'],
        'Fibo_61_8_resistance'              => ['table6_infos', 'column_jj'],
        'Fibo_78_6_res_Value'               => ['table6_infos', 'column_jk'],
        'Fibo_78_6_res_Value_%'             => ['table6_infos', 'column_jl'],
        'Fibo_78_6_resistance'              => ['table6_infos', 'column_jm'],
        'Fibo_E_127_2_res_Value'            => ['table6_infos', 'column_jn'],
        'Fibo_E_127_2_res_Value_%'          => ['table6_infos', 'column_jo'],
        'Fibo_E_127_2_resistance'           => ['table6_infos', 'column_jp'],
        'Fibo_E_161_8_res_Value'            => ['table6_infos', 'column_jq'],
        'Fibo_E_161_8_res_Value_%'          => ['table6_infos', 'column_jr'],
        'Fibo_E_161_8_resistance'           => ['table6_infos', 'column_js']
        // ... and so on for all 300 columns
    ];

    /**
     * Create a new job instance.
     */
    protected $filePath;
    protected $headers;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
        // Map original CSV headers to your tables/columns (as defined in Step 3)
        $this->headers = self::COLUMN_MAPPING; 
    }

    /**
     * Execute the job.
     */

    public function handle()
    {
        try {
            if (!file_exists($this->filePath)) {
                throw new \Exception("File not found at: " . $this->filePath);
            }
            $csv = Reader::createFromPath($this->filePath, 'r');
            $csv->setHeaderOffset(0);
            $records = $csv->getRecords();
            // dd($this->filePath);

            foreach ($records as $record) {
                DB::transaction(function () use ($record) {
                    // 1. Generate the "Glue" for this row
                    $rowUuid = (string) Str::uuid();

                    // 2. Separate the 300 columns into table-specific arrays
                    $table1Data = [];
                    $table2Data = [];
                    $table3Data = [];
                    $table4Data = [];
                    $table5Data = [];
                    $table6Data = [];
                    // ... add other table arrays

                    foreach ($record as $csvHeader => $csvValue) {
                        if (isset($this->headers[$csvHeader])) {
                            [$targetTable, $targetColumn] = $this->headers[$csvHeader];
                            
                            if ($targetTable === 'table1_infos') {
                                $table1Data[$targetColumn] = $csvValue;
                            } elseif ($targetTable === 'table2_infos') {
                                $table2Data[$targetColumn] = $csvValue;
                            } elseif ($targetTable === 'table3_infos') {
                                $table3Data[$targetColumn] = $csvValue;
                            } elseif ($targetTable === 'table4_infos') {
                                $table4Data[$targetColumn] = $csvValue;
                            } elseif ($targetTable === 'table5_infos') {
                                $table5Data[$targetColumn] = $csvValue;
                            } elseif ($targetTable === 'table6_infos') {
                                $table6Data[$targetColumn] = $csvValue;
                            }
                            // ... add elseif for other tables
                        }
                    }

                    // 3. Insert Sub-Tables (Include the UUID for reference)
                    $t1 = Table1Info::create(array_merge($table1Data, ['row_identifier' => $rowUuid]));
                    $t2 = Table2Info::create(array_merge($table2Data, ['row_identifier' => $rowUuid]));
                    $t3 = Table3Info::create(array_merge($table3Data, ['row_identifier' => $rowUuid]));
                    $t4 = Table4Info::create(array_merge($table4Data, ['row_identifier' => $rowUuid]));
                    $t5 = Table5Info::create(array_merge($table5Data, ['row_identifier' => $rowUuid]));
                    $t6 = Table6Info::create(array_merge($table6Data, ['row_identifier' => $rowUuid]));
                    // ... repeat for all other tables

                    // 4. Create the Main record that holds all the Foreign Keys
                    MainData::create([
                        'row_identifier'    => $rowUuid,
                        'table1_info_id'    => $t1->id,
                        'table2_info_id'    => $t2->id,
                        'table3_info_id'    => $t3->id,
                        'table4_info_id'    => $t4->id,
                        'table5_info_id'    => $t5->id,
                        'table6_info_id'    => $t6->id,
                        // ... add all other IDs here
                    ]);
                });
            }
        } catch (\Exception $e) {
            // This will write the exact error and the row data to storage/logs/laravel.log
            Log::error('CSV Import Failed!');
            Log::error('Error Message: ' . $e->getMessage());
            Log::error('On Line: ' . $e->getLine());
            
            // Throw the error again so Laravel knows the job failed
            throw $e;
        }
    }

    // public function handle(): void
    // {
    //     //
    //     $csv = Reader::createFromPath($this->filePath, 'r');
    //     $csv->setHeaderOffset(0); // Assuming the first row is headers
        
    //     // Use an iterator to process row by row
    //     $records = $csv->getRecords();

    //     foreach ($records as $record) {
    //         DB::transaction(function () use ($record) {
    //             // Prepare data arrays for each sub-table
    //             $data = [
    //                 'table1_info' => [],
    //                 'table2_info' => [],
    //                 // ... all 6-7 tables
    //             ];
    //             $mainData = ['original_csv_pk' => ''];

    //             // 2. Map CSV data to table arrays
    //             foreach ($record as $csvHeader => $csvValue) {
    //                 if (isset($this->headers[$csvHeader])) {
    //                     [$targetTable, $targetColumn] = $this->headers[$csvHeader];

    //                     if ($targetTable === 'main') {
    //                         $mainData[$targetColumn] = $csvValue;
    //                     } else {
    //                         $data[$targetTable][$targetColumn] = $csvValue;
    //                     }
    //                 }
    //             }
                
    //             $originalPk = $mainData['original_csv_pk'];

    //             // 3. Insert into normalized tables and get their PKs
                
    //             // --- Table 1 Insertion ---
    //             $data['table1_info']['csv_pk_value'] = $originalPk; // Add the original PK for easier debugging/lookup
    //             $table1 = Table1Info::firstOrCreate(['csv_pk_value' => $originalPk], $data['table1_info']);
                
    //             // --- Table 2 Insertion ---
    //             $data['table2_details']['csv_pk_value'] = $originalPk;
    //             $table2 = Table2Info::firstOrCreate(['csv_pk_value' => $originalPk], $data['table2_details']);
                
    //             // ... Repeat for all 6-7 tables

    //             // 4. Create the main record with Foreign Keys
    //             $mainRecord = MainData::firstOrCreate(
    //                 ['original_csv_pk' => $originalPk],
    //                 [
    //                     'table1_info_id'    => $table1->id,
    //                     'table2_details_id' => $table2->id,
    //                     // ... all 6-7 FKs
    //                 ]
    //             );
    //         });
    //     }
    // }
}
