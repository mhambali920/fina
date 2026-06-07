import { Form, Head } from '@inertiajs/react';
import { FileText, ReceiptText, Sparkles, Upload } from 'lucide-react';
import TransactionController from '@/actions/App/Http/Controllers/TransactionController';
import InputError from '@/components/input-error';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { create } from '@/routes/transactions/extract';

type AiMetadata = {
    confidence_score?: number | string | null;
    ai_suggested_category?: string | null;
    raw_ocr_text?: string | null;
};

type TransactionResult = {
    type?: 'income' | 'expense' | string | null;
    amount?: number | string | null;
    transaction_date?: string | null;
    title?: string | null;
    merchant_name?: string | null;
    category?: string | null;
    payment_method?: string | null;
    ai_metadata?: AiMetadata | null;
};

type Props = {
    initialData: TransactionResult | null;
};

const formatCurrency = (amount?: number | string | null) => {
    if (amount === null || amount === undefined || amount === '') {
        return '-';
    }

    const numericAmount =
        typeof amount === 'number' ? amount : Number(amount.toString());

    if (Number.isNaN(numericAmount)) {
        return amount.toString();
    }

    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(numericAmount);
};

const formatConfidence = (score?: number | string | null) => {
    if (score === null || score === undefined || score === '') {
        return '-';
    }

    const numericScore =
        typeof score === 'number' ? score : Number(score.toString());

    if (Number.isNaN(numericScore)) {
        return score.toString();
    }

    return `${Math.round(numericScore * 100)}%`;
};

export default function TransactionForm({ initialData }: Props) {
    return (
        <>
            <Head title="Extract transaction" />

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
                <div className="flex flex-col gap-2">
                    <div className="flex items-center gap-2">
                        <ReceiptText className="size-5 text-muted-foreground" />
                        <h1 className="text-2xl font-semibold tracking-normal">
                            Extract transaction
                        </h1>
                    </div>
                    <p className="max-w-2xl text-sm text-muted-foreground">
                        Upload a receipt image or paste transaction text to let
                        AI extract structured finance data.
                    </p>
                </div>

                <div className="grid gap-6 xl:grid-cols-[minmax(0,1fr)_420px]">
                    <Card className="rounded-lg">
                        <CardHeader>
                            <CardTitle>Source</CardTitle>
                            <CardDescription>
                                Use text, an image, or both. Images can be up to
                                5 MB.
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <Form
                                {...TransactionController.extractAi.form()}
                                className="space-y-6"
                            >
                                {({ processing, errors }) => (
                                    <>
                                        <div className="grid gap-2">
                                            <Label htmlFor="content">
                                                Transaction text
                                            </Label>
                                            <textarea
                                                id="content"
                                                name="content"
                                                rows={8}
                                                className="flex min-h-32 w-full rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs transition-[color,box-shadow] outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                                                placeholder="Example: Paid lunch at Kopi Senja, Rp85.000 on 2026-06-07"
                                            />
                                            <InputError
                                                message={errors.content}
                                            />
                                        </div>

                                        <div className="grid gap-2">
                                            <Label htmlFor="attachment">
                                                Receipt image
                                            </Label>
                                            <div className="grid gap-3 rounded-lg border border-dashed p-4">
                                                <div className="flex items-center gap-3">
                                                    <div className="flex size-10 items-center justify-center rounded-md bg-muted">
                                                        <Upload className="size-5 text-muted-foreground" />
                                                    </div>
                                                    <div className="grid gap-1">
                                                        <span className="text-sm font-medium">
                                                            Upload JPG, PNG, or
                                                            WebP receipt
                                                        </span>
                                                        <span className="text-xs text-muted-foreground">
                                                            The image is sent
                                                            directly for AI
                                                            extraction.
                                                        </span>
                                                    </div>
                                                </div>
                                                <Input
                                                    id="attachment"
                                                    name="attachment"
                                                    type="file"
                                                    accept="image/*"
                                                />
                                            </div>
                                            <InputError
                                                message={errors.attachment}
                                            />
                                        </div>

                                        <Button
                                            type="submit"
                                            disabled={processing}
                                            className="gap-2"
                                        >
                                            {processing ? (
                                                <Spinner />
                                            ) : (
                                                <Sparkles className="size-4" />
                                            )}
                                            Extract transaction
                                        </Button>
                                    </>
                                )}
                            </Form>
                        </CardContent>
                    </Card>

                    <Card className="rounded-lg">
                        <CardHeader>
                            <div className="flex items-center justify-between gap-3">
                                <div className="grid gap-1.5">
                                    <CardTitle>Result</CardTitle>
                                    <CardDescription>
                                        Structured data returned by the agent.
                                    </CardDescription>
                                </div>
                                {initialData?.type && (
                                    <Badge
                                        variant={
                                            initialData.type === 'income'
                                                ? 'default'
                                                : 'secondary'
                                        }
                                    >
                                        {initialData.type}
                                    </Badge>
                                )}
                            </div>
                        </CardHeader>
                        <CardContent>
                            {initialData ? (
                                <div className="space-y-5">
                                    <div className="grid gap-3">
                                        <ResultRow
                                            label="Title"
                                            value={initialData.title}
                                        />
                                        <ResultRow
                                            label="Amount"
                                            value={formatCurrency(
                                                initialData.amount,
                                            )}
                                        />
                                        <ResultRow
                                            label="Date"
                                            value={initialData.transaction_date}
                                        />
                                        <ResultRow
                                            label="Category"
                                            value={
                                                initialData.category ??
                                                initialData.ai_metadata
                                                    ?.ai_suggested_category
                                            }
                                        />
                                        <ResultRow
                                            label="Merchant"
                                            value={initialData.merchant_name}
                                        />
                                        <ResultRow
                                            label="Payment"
                                            value={initialData.payment_method}
                                        />
                                        <ResultRow
                                            label="Confidence"
                                            value={formatConfidence(
                                                initialData.ai_metadata
                                                    ?.confidence_score,
                                            )}
                                        />
                                    </div>

                                    {initialData.ai_metadata?.raw_ocr_text && (
                                        <Alert>
                                            <FileText className="size-4" />
                                            <AlertTitle>OCR text</AlertTitle>
                                            <AlertDescription>
                                                {
                                                    initialData.ai_metadata
                                                        .raw_ocr_text
                                                }
                                            </AlertDescription>
                                        </Alert>
                                    )}
                                </div>
                            ) : (
                                <div className="flex min-h-64 flex-col items-center justify-center gap-3 rounded-lg border border-dashed p-6 text-center">
                                    <Sparkles className="size-8 text-muted-foreground" />
                                    <div className="grid gap-1">
                                        <p className="text-sm font-medium">
                                            No extraction yet
                                        </p>
                                        <p className="max-w-xs text-sm text-muted-foreground">
                                            Submit text or a receipt image to
                                            preview the extracted transaction
                                            fields here.
                                        </p>
                                    </div>
                                </div>
                            )}
                        </CardContent>
                    </Card>
                </div>
            </div>
        </>
    );
}

function ResultRow({
    label,
    value,
}: {
    label: string;
    value?: string | number | null;
}) {
    return (
        <div className="grid gap-1 rounded-lg border p-3">
            <dt className="text-xs font-medium text-muted-foreground uppercase">
                {label}
            </dt>
            <dd className="text-sm font-medium break-words">{value || '-'}</dd>
        </div>
    );
}

TransactionForm.layout = {
    breadcrumbs: [
        {
            title: 'Extract transaction',
            href: create(),
        },
    ],
};
